<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\DeleteAction as ActionsDeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use PhpParser\Node\Stmt\Label;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-m-users';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                ->label('Name')
                ->required(),
                TextInput::make('phone')
                ->label('Phone')
                ->required(),
                Select::make('gender')
                ->label('Gender')
                ->required()
                ->options([
                    'Male'=>'Male',
                    'Female'=>'Female',
                ]),
                 Select::make('role')
                ->label('Role')
                ->required()
                ->options([
                    'Admin'=>'Admin',
                    'User'=>'User',
                ]),
                TextInput::make('email')
                ->label('email')
                ->email()
                ->required(),
                TextInput::make('password')
                ->password()
                ->required()
                ->visibleOn('create')
                ->revealable()

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                ->sortable()
                ->toggleable(),
                TextColumn::make('name')
                ->sortable()
                ->searchable()
                ->toggleable(),
                TextColumn::make('phone')
                ->searchable()
                ->toggleable(),
                TextColumn::make('email')
                ->searchable()
                ->toggleable(),
                TextColumn::make('gender')
                ->toggleable(),
                TextColumn::make('role')
                ->toggleable()
                ->badge()
                ->color(function(string $state): string{
                    return match($state){
                        'Admin'=>'danger',
                        // 'editor'=>'info',
                        'User'=>'success'
                    };
                }),
                TextColumn::make('code')
                ->toggleable(),
                TextColumn::make('created_at')
                ->label('published')
                ->sortable()
                ->searchable()
                ->dateTime('d-m-Y')
                ->toggleable(),
                // TextColumn::make('updated_at')
                // ->label('updated')
                // ->dateTime('d-m-Y'),



            ]) ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()->iconButton(),
                ActionsDeleteAction::make()->iconButton(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
