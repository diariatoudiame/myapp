<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JobOfferResource\Pages;
use App\Models\JobOffer;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class JobOfferResource extends Resource
{
    protected static ?string $model = JobOffer::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $pluralModelLabel = 'Offres';
    protected static ?string $modelLabel = 'Offre';

    protected static ?string $navigationLabel = 'Offres d\'emploi';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Titre')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\RichEditor::make('description')
                            ->label('Description')
                            ->required()
                            ->columnSpan('full'),

                        Forms\Components\Select::make('contract_type')
                            ->label('Type de contrat')
                            ->options([
                                'CDI' => 'CDI',
                                'CDD' => 'CDD',
                                'Stage' => 'Stage',
                                'Alternance' => 'Alternance',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('min_salary')
                            ->label('Salaire minimum')
                            ->numeric()
                            ->minValue(0),

                        Forms\Components\TextInput::make('max_salary')
                            ->label('Salaire maximum')
                            ->numeric()
                            ->minValue(0)
                            ->gt('min_salary'),

                        Forms\Components\DatePicker::make('publication_date')
                            ->label('Date de publication'),

                        Forms\Components\DatePicker::make('limit_date')
                            ->label('Date limite')
                            ->required()
                            ->after('publication_date'),

                        Forms\Components\Select::make('status')
                            ->label('Statut')
                            ->options([
                                'brouillon' => 'Brouillon',
                                'publiée' => 'Publiée',
                                'en_cours_d_etude' => 'En cours d\'étude',
                                'fermé' => 'Fermée',
                            ])
                            ->required(),

                        Forms\Components\TagsInput::make('competences')
                            ->label('Compétences requises')
                            ->required(),

                        Forms\Components\TextInput::make('departement')
                            ->label('Département')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('position')
                            ->label('Poste')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(2)
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('contract_type')
                    ->label('Type de contrat')
                    ->sortable(),

                Tables\Columns\TextColumn::make('departement')
                    ->label('Département')
                    ->sortable(),

                Tables\Columns\TextColumn::make('publication_date')
                    ->label('Date de publication')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('limit_date')
                    ->label('Date limite')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'brouillon' => 'gray',
                        'publiée' => 'success',
                        'en_cours_d_etude' => 'warning',
                        'fermé' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'brouillon' => 'Brouillon',
                        'publiée' => 'Publiée',
                        'en_cours_d_etude' => 'En cours d\'étude',
                        'fermé' => 'Fermée',
                        default => $state,
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'brouillon' => 'Brouillon',
                        'publiée' => 'Publiée',
                        'en_cours_d_etude' => 'En cours d\'étude',
                        'fermé' => 'Fermée',
                    ]),

                Tables\Filters\SelectFilter::make('contract_type')
                    ->label('Type de contrat')
                    ->options([
                        'CDI' => 'CDI',
                        'CDD' => 'CDD',
                        'Stage' => 'Stage',
                        'Alternance' => 'Alternance',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('change_status')
                    ->label('Changer le statut')
                    ->icon('heroicon-m-pencil-square')
                    ->form([
                        Forms\Components\Select::make('status')
                            ->label('Statut')
                            ->options([
                                'brouillon' => 'Brouillon',
                                'publiée' => 'Publiée',
                                'en_cours_d_etude' => 'En cours d\'étude',
                                'fermé' => 'Fermée',
                            ])
                            ->required()
                    ])
                    ->action(function (JobOffer $record, array $data): void {
                        $updateData = ['status' => $data['status']];

                        // Si le nouveau statut est "publiée" et qu'il n'y a pas déjà une date de publication
                        if ($data['status'] === 'publiée' && !$record->publication_date) {
                            $updateData['publication_date'] = Carbon::now();
                        }

                        $record->update($updateData);
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJobOffers::route('/'),
            'create' => Pages\CreateJobOffer::route('/create'),
            'edit' => Pages\EditJobOffer::route('/{record}/edit'),
        ];
    }
}
