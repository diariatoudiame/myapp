<?php
namespace App\Filament\Resources;

use App\Filament\Resources\EmployeeResource\Pages;
use App\Mail\AccountCreated;
use App\Models\Employee;
use App\Models\User;
use App\Models\Contract;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Mail;

class EmployeeResource extends Resource
{
    protected static ?string $model = Employee::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Employés';
    protected static ?string $pluralModelLabel = 'Employés';
    protected static ?string $modelLabel = 'Employé';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Employé')
                    ->tabs([
                        Tabs\Tab::make('Informations personnelles')
                            ->icon('heroicon-o-user')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nom complet')
                                    ->required(),
                                TextInput::make('email')
                                    ->label('Email')
                                    ->email()
                                    ->required(),
                                TextInput::make('phone')
                                    ->label('Téléphone')
                                    ->tel()
                                    ->required(),
                                TextInput::make('password')
                                    ->label('Mot de passe')
                                    ->password()
                                    ->required(fn (string $operation): bool => $operation === 'create')
                                    ->dehydrateStateUsing(fn ($state) => Hash::make($state)),
                                Textarea::make('address')
                                    ->label('Adresse')
                                    ->columnSpanFull(),
                                Select::make('role')
                                    ->label('Rôle')
                                    ->options([
                                        'admin' => 'Admin',
                                        'manager' => 'Manager',
                                    ])
                                    ->required(),
                            ])->columns(2),
                        Tabs\Tab::make('Informations professionnelles')
                            ->icon('heroicon-o-briefcase')
                            ->schema([
                                TextInput::make('position')
                                    ->label('Poste')
                                    ->required(),
                                TextInput::make('department')
                                    ->label('Département')
                                    ->required(),
                                DatePicker::make('hiredate')
                                    ->label('Date d\'embauche')
                                    ->required(),
                                Select::make('marital_status')
                                    ->label('Statut Marital')
                                    ->options([
                                        'single' => 'Célibataire',
                                        'married' => 'Marié(e)',
                                        'divorced' => 'Divorcé(e)',
                                        'widowed' => 'Veuf/Veuve',
                                    ])
                                    ->required(),
                            ])->columns(2),
                        Tabs\Tab::make('Contrat')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Select::make('contract_type')
                                    ->label('Type de Contrat')
                                    ->options([
                                        'CDI' => 'CDI',
                                        'CDD' => 'CDD',
                                        'Stage' => 'Stage',
                                        'Alternance' => 'Alternance',
                                    ])
                                    ->required()
                                    ->live(),
                                DatePicker::make('contract_start_date')
                                    ->label('Date de début')
                                    ->required(),
                                DatePicker::make('contract_end_date')
                                    ->label('Date de fin')
                                    ->required(fn ($get) => $get('contract_type') === 'CDD')
                                    ->hidden(fn ($get) => $get('contract_type') === 'CDI'),
                                TextInput::make('salary')
                                    ->label('Salaire')
                                    ->numeric()
                                    ->prefix('€')
                                    ->required(),
                            ])->columns(2),
                    ])->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nom Complet')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.phone')
                    ->label('Téléphone')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('position')
                    ->label('Poste')
                    ->searchable(),
                Tables\Columns\TextColumn::make('department')
                    ->label('Département')
                    ->searchable(),
                Tables\Columns\TextColumn::make('hiredate')
                    ->label('Date d\'embauche')
                    ->date()
                    ->sortable(),
//                Tables\Columns\TextColumn::make('contract_type')
//                    ->label('Type de Contrat')
//                    ->sortable(),
//                Tables\Columns\TextColumn::make('contract_start_date')
//                    ->label('Début de contrat')
//                    ->date(),
//                Tables\Columns\TextColumn::make('contract_end_date')
//                    ->label('Fin de contrat')
//                    ->date(),
//                Tables\Columns\TextColumn::make('created_at')
//                    ->label('Créé le')
//                    ->dateTime()
//                    ->sortable(),
                Tables\Columns\TextColumn::make('user.role')
                    ->label('Rôle')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEmployees::route('/'),
            'create' => Pages\CreateEmployee::route('/create'),
            'edit' => Pages\EditEmployee::route('/{record}/edit'),
        ];
    }

    public static function createEmployee(array $data): Employee
    {
        // Créer l'utilisateur dans la table users
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        // Créer l'employé dans la table employees
        $employee = Employee::create([
            'user_id' => $user->id,
            'position' => $data['position'],
            'department' => $data['department'],
            'hiredate' => $data['hiredate'],
            'address' => $data['address'],
            'marital_status' => $data['marital_status'],
        ]);
        Mail::to($user->email)->send(new AccountCreated($user));

        // Validation des dates de contrat pour éviter les erreurs
        $contractEndDate = $data['contract_type'] === 'CDD' ? $data['contract_end_date'] : null;

        // Créer le contrat dans la table contracts
        Contract::create([
            'employee_id' => $employee->id,
            'contract_type' => $data['contract_type'],
            'start_date' => $data['contract_start_date'],
            'end_date' => $contractEndDate,
            'salary' => $data['salary'],
        ]);

        // Notification de succès
        Notification::make()
            ->title('Employé et contrat créés avec succès')
            ->success()
            ->send();

        // Retourner l'employé créé
        return $employee;
    }




}

