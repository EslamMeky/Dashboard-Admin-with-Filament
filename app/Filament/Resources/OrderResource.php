<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-m-credit-card';
    public static function canCreate(): bool
    {
    return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('transaction_id'),
                 TextInput::make('order_id'),
                 TextInput::make('code_user'),
                 TextInput::make('user_id'),
                 TextInput::make('type_user'),
                 TextInput::make('payment_method'),
                 TextInput::make('status'),
                 TextInput::make('amount_cents'),
                 TextInput::make('currency'),
                 TextInput::make('discount'),
                 TextInput::make('before_discount'),
                 TextInput::make('shipping_data'),
                 TextInput::make('items'),
                 TextInput::make('commission_paid'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                ->toggleable(),
                TextColumn::make('transaction_id')
                ->label('Transaction ID')
                ->toggleable(),
                TextColumn::make('order_id')
                ->label('Order ID')
                ->toggleable(),
                TextColumn::make('code_user')
                ->label('Code User')
                ->toggleable(),
                TextColumn::make('users.name')
                ->label('Customer Name')
                ->toggleable(),
                TextColumn::make('type_user')
                ->label('Type User')
                ->toggleable(),
                TextColumn::make('payment_method')
                ->label('Payment Method')
                ->toggleable(),

                TextColumn::make('status')
                ->label('Status')
                ->toggleable()
                ->badge()
                ->color(function(string $state): string{
                    return match($state){
                        'Cash On Delivery'=>'danger',
                        // 'editor'=>'info',
                        'Visa'=>'success'
                    };
                }),
                TextColumn::make('amount_cents')
                ->label('Amount')
                ->toggleable(),
                TextColumn::make('currency')
                ->label('Currancy')
                ->toggleable(),
                TextColumn::make('discount')
                ->label('Discount')
                ->toggleable(),
                TextColumn::make('before_discount')
                ->label('Before Dicount')
                ->toggleable(),
                TextColumn::make('shipping_data')
                ->label('Shipping Data')
                ->toggleable(),
                TextColumn::make('items')
                ->label('Items')
                ->toggleable(),
                TextColumn::make('commission_paid')
                ->label('Commision Paid')
                ->toggleable(),
                 TextColumn::make('created_at')
                ->label('published')
                ->sortable()
                ->searchable()
                ->dateTime('d-m-Y')
                ->toggleable(),
            ])->defaultSort('created_at','desc')
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                ViewAction::make()->iconButton(),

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
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
