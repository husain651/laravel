<?php

namespace App\Filament\Clusters\Settings\Pages;

use App\Filament\Clusters\Settings\SettingsCluster;
use App\Models\SiteSetting;
use DateTimeZone;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;

class ManageGeneral extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.clusters.settings.pages.manage-general';

    protected static ?string $cluster = SettingsCluster::class;

    protected static ?string $title = 'General Settings';

    protected static ?string $navigationLabel = 'General';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Arr::only(
            SiteSetting::current()->attributesToArray(),
            array_keys(SiteSetting::defaults()),
        ));
    }

    public function form(Schema $schema): Schema
    {
        $weekdays = [
            'Monday',
            'Tuesday',
            'Wednesday',
            'Thursday',
            'Friday',
            'Saturday',
            'Sunday',
        ];
        return $schema
            ->components([
                Section::make('Business details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Shop name')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('site_description')
                            ->label('Shop description')
                            ->rows(3)
                            ->maxLength(1000),
                        TextInput::make('support_email')
                            ->label('Support email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        TextInput::make('business_phone')
                            ->label('Phone')
                            ->tel()
                            ->maxLength(30),
                        Textarea::make('business_address')
                            ->label('Business address')
                            ->rows(2)
                            ->maxLength(1000),
                    ]),
                Section::make('Branding')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('logo_path')
                            ->label('Shop logo')
                            ->image()
                            ->disk('public')
                            ->directory('site-branding')
                            ->visibility('public')
                            ->maxSize(2048),
                        FileUpload::make('favicon_path')
                            ->label('Favicon')
                            ->image()
                            ->disk('public')
                            ->directory('site-branding')
                            ->visibility('public')
                            ->maxSize(512),
                        ColorPicker::make('primary_color')
                            ->label('Primary color')
                            ->hex()
                            ->rules(['regex:/^#[0-9a-fA-F]{6}$/'])
                            ->required(),
                    ]),
                Section::make('Opening hours')
                    ->description('These are the default hours shown for branches without their own schedule.')
                    ->schema([
                        Repeater::make('opening_hours')
                            ->label('Weekly schedule')
                            ->schema([
                                Select::make('day')
                                    ->options(array_combine($weekdays, $weekdays))
                                    ->disabled()
                                    ->dehydrated()
                                    ->required(),
                                Toggle::make('is_closed')
                                    ->label('Closed'),
                                TimePicker::make('opens_at')
                                    ->label('Opens')
                                    ->format('H:i')
                                    ->seconds(false)
                                    ->native(false)
                                    ->required(fn (Get $get): bool => ! $get('is_closed'))
                                    ->visible(fn (Get $get): bool => ! $get('is_closed')),
                                TimePicker::make('closes_at')
                                    ->label('Closes')
                                    ->format('H:i')
                                    ->seconds(false)
                                    ->native(false)
                                    ->required(fn (Get $get): bool => ! $get('is_closed'))
                                    ->visible(fn (Get $get): bool => ! $get('is_closed')),
                            ])
                            ->columns(4)
                            ->addable(false)
                            ->deletable(false)
                            ->reorderable(false)
                            ->itemLabel(fn (array $state): ?string => $state['day'] ?? null),
                    ]),
                Section::make('Holiday closures')
                    ->description('Add one-day closures that apply to all branches.')
                    ->schema([
                        Repeater::make('holiday_closures')
                            ->label('Closures')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Holiday or closure')
                                    ->required()
                                    ->maxLength(100),
                                DatePicker::make('date')
                                    ->label('Date')
                                    ->required()
                                    ->format('Y-m-d'),
                            ])
                            ->columns(2)
                            ->addActionLabel('Add closure')
                            ->reorderable(false),
                    ]),
                Section::make('Localization')
                    ->columns(2)
                    ->schema([
                        Select::make('timezone')
                            ->searchable()
                            ->getSearchResultsUsing(fn (string $search): array => collect(DateTimeZone::listIdentifiers())
                                ->filter(fn (string $timezone): bool => str_contains(mb_strtolower($timezone), mb_strtolower($search)))
                                ->take(50)
                                ->mapWithKeys(fn (string $timezone): array => [$timezone => $timezone])
                                ->all())
                            ->getOptionLabelUsing(fn (?string $value): ?string => $value)
                            ->required(),
                        Select::make('currency')
                            ->options([
                                'USD' => 'US Dollar (USD)',
                                'PKR' => 'Pakistani Rupee (PKR)',
                                'GBP' => 'British Pound (GBP)',
                                'EUR' => 'Euro (EUR)',
                                'CAD' => 'Canadian Dollar (CAD)',
                            ])
                            ->helperText('Existing product prices display in this currency; amounts are not converted.')
                            ->required(),
                        Radio::make('date_format')
                            ->label('Date format')
                            ->options([
                                'M j, Y' => 'Dec 5, 2026',
                                'Y-m-d' => '2026-12-05',
                                'd/m/Y' => '05/12/2026',
                            ])
                            ->required(),
                        Radio::make('time_format')
                            ->label('Time format')
                            ->options([
                                'g:i A' => '7:00 AM',
                                'H:i' => '07:00',
                            ])
                            ->required(),
                    ]),
                Section::make('Social links')
                    ->columns(2)
                    ->schema([
                        TextInput::make('social_links.instagram')
                            ->label('Instagram')
                            ->url()
                            ->rule('url:http,https')
                            ->maxLength(255),
                        TextInput::make('social_links.facebook')
                            ->label('Facebook')
                            ->url()
                            ->rule('url:http,https')
                            ->maxLength(255),
                        TextInput::make('social_links.other')
                            ->label('Other profile')
                            ->url()
                            ->rule('url:http,https')
                            ->maxLength(255),
                    ]),
                Section::make('Notifications')
                    ->columns(2)
                    ->schema([
                        Toggle::make('contact_form_notifications_enabled')
                            ->label('Email contact-form messages')
                            ->default(true),
                        TextInput::make('contact_notification_email')
                            ->label('Notification email')
                            ->email()
                            ->helperText('Leave blank to send contact alerts to the support email.')
                            ->maxLength(255),
                        Toggle::make('product_notifications_enabled')
                            ->label('In-app product change alerts')
                            ->default(true)
                            ->helperText('Product changes are sent to the admin account that made the change.'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        SiteSetting::query()->updateOrCreate(
            ['id' => 1],
            $this->form->getState(),
        );

        Notification::make()
            ->title('Settings saved')
            ->success()
            ->send();
    }
}
