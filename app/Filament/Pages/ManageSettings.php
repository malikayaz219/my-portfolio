<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use UnitEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSettings extends Page
{
    protected static string|UnitEnum|null $navigationGroup = 'Site';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Settings';

    protected static ?string $title = 'Site settings';

    protected static ?int $navigationSort = 10;

    /** @var array<string, mixed> */
    public ?array $data = [];

    public const PAGES = ['home' => 'Home', 'about' => 'About', 'services' => 'Services', 'projects' => 'Projects', 'contact' => 'Contact', 'privacy' => 'Privacy'];

    public function mount(): void
    {
        $data = [];
        foreach (['site_title', 'email', 'phone', 'whatsapp', 'github', 'linkedin'] as $k) {
            $data[$k] = Setting::get($k);
        }
        foreach (['show_client_name' => true, 'show_current_job' => false] as $k => $default) {
            $data[$k] = Setting::flag($k, $default);
        }
        foreach (array_keys(self::PAGES) as $page) {
            $data["meta_{$page}_title"] = Setting::get("meta_{$page}_title");
            $data["meta_{$page}_description"] = Setting::get("meta_{$page}_description");
        }
        $this->form->fill($data);
    }

    public function form(Schema $schema): Schema
    {
        $seo = [];
        foreach (self::PAGES as $key => $label) {
            $seo[] = Section::make("{$label} page")->columns(2)->collapsed()->schema([
                TextInput::make("meta_{$key}_title")->label('Meta title')->maxLength(70),
                Textarea::make("meta_{$key}_description")->label('Meta description')->rows(2)->maxLength(170),
            ]);
        }

        return $schema->statePath('data')->components([
            Section::make('Contact information')->columns(2)->schema([
                TextInput::make('site_title')->required(),
                TextInput::make('email')->email()->required(),
                TextInput::make('phone')->required(),
                TextInput::make('whatsapp')->label('WhatsApp link')->url(),
                TextInput::make('github')->url(),
                TextInput::make('linkedin')->url(),
            ]),
            Section::make('Display flags')->schema([
                Toggle::make('show_client_name')->label('Show "Built for Global Ehsan Relief" on the relief portal project'),
                Toggle::make('show_current_job')->label('Show current job on the About timeline'),
            ]),
            Section::make('SEO per page')->schema($seo),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([Actions::make([Action::make('save')->label('Save settings')->submit('save')->keyBindings(['mod+s'])])]),
        ]);
    }

    public function save(): void
    {
        foreach ($this->form->getState() as $key => $value) {
            Setting::put($key, $value);
        }

        Notification::make()->title('Settings saved')->success()->send();
    }
}
