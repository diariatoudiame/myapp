<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeaveAbsenceResource\Pages;
use App\Models\LeaveAbsence;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class LeaveAbsenceResource extends Resource
{
    protected static ?string $model = LeaveAbsence::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Congés';
    protected static ?string $pluralModelLabel = 'Congés';
    protected static ?string $modelLabel = 'Congé';

    public static function form(Form $form): Form
    {
        $isManager = auth()->user()->isManager();

        return $form
            ->schema([
                Forms\Components\Hidden::make('employee_id')
                    ->default(fn() => Auth::user()->employee->id)
                    ->required(),

                Forms\Components\Select::make('type')
                    ->label('Type de congé')
                    ->options([
                        'conge_paye' => 'Congé payé',
                        'maladie' => 'Maladie',
                        'formation' => 'Formation',
                        'autre' => 'Autre',
                    ])
                    ->required()
                    ->disabled(fn ($record) =>
                        !auth()->user()->isManager() && $record && $record->status !== 'en_attente'),

                Forms\Components\DatePicker::make('start_date')
                    ->label('Date de début')
                    ->required()
                    ->disabled(fn ($record) =>
                        !auth()->user()->isManager() && $record && $record->status !== 'en_attente'),

                Forms\Components\DatePicker::make('end_date')
                    ->label('Date de fin')
                    ->required()
                    ->disabled(fn ($record) =>
                        !auth()->user()->isManager() && $record && $record->status !== 'en_attente'),

                Forms\Components\Textarea::make('motif')
                    ->label('Motif')
                    ->nullable()
                    ->disabled(fn ($record) =>
                        !auth()->user()->isManager() && $record && $record->status !== 'en_attente'),

                Forms\Components\Select::make('status')
                    ->label('Statut')
                    ->options([
                        'en_attente' => 'En attente',
                        'approuve' => 'Approuvé',
                        'refuse' => 'Refusé',
                    ])
                    ->default('en_attente')
                    ->visible(fn() => auth()->user()->isManager()),

                Forms\Components\Textarea::make('comment')
                    ->label('Commentaire')
                    ->nullable()
                    ->visible(fn() => auth()->user()->isManager()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                if (auth()->user()->isEmployee()) {
                    $query->where('employee_id', auth()->user()->employee->id);
                }
            })
            ->columns([
                Tables\Columns\TextColumn::make('employee.user.name')
                    ->label('Employé')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('Type de congé')
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'conge_paye' => 'Congé payé',
                        'maladie' => 'Maladie',
                        'formation' => 'Formation',
                        'autre' => 'Autre',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('start_date')
                    ->label('Date de début')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_date')
                    ->label('Date de fin')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'en_attente' => 'En attente',
                        'approuve' => 'Approuvé',
                        'refuse' => 'Refusé',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'en_attente' => 'warning',
                        'approuve' => 'success',
                        'refuse' => 'danger',
                        default => 'secondary',
                    }),

//                Tables\Columns\TextColumn::make('motif')
//                    ->label('Motif')
//                    ->limit(30)
//                    ->wrap(),

//                Tables\Columns\TextColumn::make('comment')
//                    ->label('Commentaire')
//                    ->visible(fn() => auth()->user()->isManager())
//                    ->limit(30)
//                    ->wrap(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'en_attente' => 'En attente',
                        'approuve' => 'Approuvé',
                        'refuse' => 'Refusé',
                    ]),

                Tables\Filters\Filter::make('start_date')
                    ->form([
                        Forms\Components\DatePicker::make('start_from')
                            ->label('Début après le'),
                        Forms\Components\DatePicker::make('start_until')
                            ->label('Début avant le'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['start_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('start_date', '>=', $date),
                            )
                            ->when(
                                $data['start_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('start_date', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn (LeaveAbsence $record): bool => static::canEdit($record)),

                Tables\Actions\Action::make('approve')
                    ->label('Approuver')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (LeaveAbsence $record): bool =>
                        auth()->user()->isManager() &&
                        $record->status === 'en_attente'
                    )
                    ->action(fn (LeaveAbsence $record) => $record->approve()),

                Tables\Actions\Action::make('refuse')
                    ->label('Refuser')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->visible(fn (LeaveAbsence $record): bool =>
                        auth()->user()->isManager() &&
                        $record->status === 'en_attente'
                    )
                    ->action(fn (LeaveAbsence $record) => $record->refuse()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()->isManager()),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeaveAbsences::route('/'),
            'create' => Pages\CreateLeaveAbsence::route('/create'),
            'edit' => Pages\EditLeaveAbsence::route('/{record}/edit'),
        ];
    }

    // Méthodes de contrôle d'accès
    public static function canCreate(): bool
    {
        return auth()->user()->isEmployee() || auth()->user()->isManager();
    }

    public static function canEdit(Model $record): bool
    {
        $user = auth()->user();

        // Les gestionnaires peuvent éditer toutes les demandes
        if ($user->isManager()) {
            return true;
        }

        // Les employés peuvent éditer uniquement leurs demandes en attente
        return $user->isEmployee()
            && $record->employee_id === $user->employee->id
            && $record->status === 'en_attente';
    }

    public static function canDelete(Model $record): bool
    {
        $user = auth()->user();

        // Les gestionnaires peuvent supprimer toutes les demandes
        if ($user->isManager()) {
            return true;
        }

        // Les employés peuvent supprimer uniquement leurs demandes en attente
        return $user->isEmployee()
            && $record->employee_id === $user->employee->id
            && $record->status === 'en_attente';
    }
}
