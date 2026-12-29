<?php

namespace Tests\Feature;

use App\Filament\Resources\Settings\Pages\ManageSettings;
use App\Models\Setting;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSettingsFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['admin.emails' => ['pemilik@example.com']]);
        $this->actingAs(User::factory()->create(['email' => 'pemilik@example.com']));
    }

    public function test_banks_are_edited_as_form_rows_and_saved_in_the_pipe_format_the_site_reads(): void
    {
        $setting = Setting::create(['key' => 'banks', 'label' => 'Rekening', 'value' => 'BCA | CAHYONO | 123 | KCP Katamso']);

        Livewire::test(ManageSettings::class)
            ->callAction(TestAction::make('edit')->table($setting), [
                'banks_items' => [
                    ['bank' => 'BCA', 'holder' => 'CAHYONO', 'number' => '123', 'branch' => 'KCP Katamso'],
                    ['bank' => 'BRI', 'holder' => 'CAHYONO', 'number' => '0331-01', 'branch' => ''],
                ],
            ])
            ->assertHasNoFormErrors();

        $this->assertSame("BCA | CAHYONO | 123 | KCP Katamso\nBRI | CAHYONO | 0331-01 | -", $setting->fresh()->value);
    }

    public function test_shipping_packages_keep_their_english_text_and_standard_flag(): void
    {
        $setting = Setting::create(['key' => 'shipping_services', 'label' => 'Paket', 'value' => 'OKE | Ekonomis | 3 hari | Murah. |']);

        Livewire::test(ManageSettings::class)
            ->callAction(TestAction::make('edit')->table($setting), [
                'services_items' => [
                    ['name' => 'Reguler', 'subtitle' => 'Ekspres', 'eta' => '1-2 hari', 'note' => 'Cepat.', 'standard' => true,
                        'subtitle_en' => 'Express', 'eta_en' => '1-2 days', 'note_en' => 'Fast.'],
                ],
            ])
            ->assertHasNoFormErrors();

        $fresh = $setting->fresh();
        $this->assertSame('Reguler | Ekspres | 1-2 hari | Cepat. | standar', $fresh->value);
        $this->assertSame('Reguler | Express | 1-2 days | Fast. | standar', $fresh->value_en);
    }

    public function test_whatsapp_number_must_be_digits_with_country_code(): void
    {
        $setting = Setting::create(['key' => 'whatsapp', 'label' => 'WA', 'value' => '6285224542593']);

        Livewire::test(ManageSettings::class)
            ->callAction(TestAction::make('edit')->table($setting), ['value' => '+62 852 2454'])
            ->assertHasFormErrors(['value']);

        Livewire::test(ManageSettings::class)
            ->callAction(TestAction::make('edit')->table($setting), ['value' => '6281234567890'])
            ->assertHasNoFormErrors();
        $this->assertSame('6281234567890', $setting->fresh()->value);
    }
}
