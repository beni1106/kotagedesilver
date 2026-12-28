<?php

namespace Tests\Unit;

use App\Support\SettingLines;
use PHPUnit\Framework\TestCase;

class SettingLinesTest extends TestCase
{
    public function test_banks_round_trip_and_dash_for_empty_branch(): void
    {
        $text = "BCA | CAHYONO | 4451048109 | KCP Katamso\nBRI | CAHYONO | 0331-01-06400-3506 | -";
        $items = SettingLines::parseBanks($text);

        $this->assertSame('BCA', $items[0]['bank']);
        $this->assertSame('', $items[1]['branch']);
        $this->assertSame($text, SettingLines::composeBanks($items));
    }

    public function test_pipes_and_newlines_typed_by_the_admin_cannot_break_the_format(): void
    {
        $text = SettingLines::composeBanks([['bank' => 'BC|A', 'holder' => "Nama\nBaris", 'number' => '123', 'branch' => '']]);

        $this->assertSame('BC/A | Nama Baris | 123 | -', $text);
        $this->assertCount(1, SettingLines::parseBanks($text));
    }

    public function test_services_round_trip_with_english_and_standard_flag(): void
    {
        $id = "OKE | Ekonomis | 3-5 hari | Murah. |\nReguler | Ekspres | 1-2 hari | Cepat. | standar";
        $en = "OKE | Economy | 3-5 days | Cheap. |\nRegular | Express | 1-2 days | Fast. | standar";
        $items = SettingLines::parseServices($id, $en);

        $this->assertFalse($items[0]['standard']);
        $this->assertTrue($items[1]['standard']);
        $this->assertSame('Express', $items[1]['subtitle_en']);
        [$outId, $outEn] = SettingLines::composeServices($items);
        $this->assertSame($id, $outId);
        $this->assertSame(str_replace('Regular', 'Reguler', $en), $outEn);
    }

    public function test_services_without_english_leave_the_english_value_empty(): void
    {
        [, $en] = SettingLines::composeServices([['name' => 'OKE', 'eta' => '3 hari']]);

        $this->assertNull($en);
    }
}
