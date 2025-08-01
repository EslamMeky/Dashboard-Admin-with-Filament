<?php

namespace App\Filament\Resources;

use App\Filament\Exports\ProductExporter;
use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Actions\DeleteAction;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Actions\Exports\Exporter;
use Filament\Forms;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\DeleteAction as ActionsDeleteAction;
// use Filament\Actions\ExportAction;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-m-folder-open';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('category_id')
                ->relationship('category','name_en')
                ->required()
                ->label('Category')
                ->placeholder('Category Name'),
                TextInput::make('name_ar')
                ->required()
                ->label('product name (Arabic)'),
                TextInput::make('name_en')
                ->required()
                ->label('product name (English)'),
                TextInput::make('desc_ar')
                ->required()
                ->label('product description (Arabic)'),
                TextInput::make('desc_en')
                ->required()
                ->label('product description (English)'),
                TextInput::make('main_price')
                ->required()
                ->label('Main Price')
                ->numeric(),
                TextInput::make('price_discount')
                ->required()
                ->label('Discount Price')
                ->numeric(),
                // ColorPicker::make('color')
                // ->required()
                // ->multiple(),

                TextInput::make('stock')
                ->required()
                ->label('stock')
                ->numeric(),
                TextInput::make('barcode')
                ->required()
                ->label('Barcode'),
                Select::make('size')
                ->options([
                    '2' => '2',
                    '4' => '4',
                    '6' => '6',
                    '8' => '8',
                    '10' => '10',
                    '12' => '12',
                    '14' => '14',
                    '16' => '16',
                ])
                ->multiple(),
                Repeater::make('color')
                ->schema([
                    ColorPicker::make('value')->label('لون')->required(),
                ])
                ->label('الألوان')
                ->default([])
                ->columns(1)
                ->dehydrated(true) // علشان يتم تخزين البيانات
                ->cloneable() // يسمح بعمل نسخ
                ->addActionLabel('+')
                ->itemLabel(fn ($state) => $state['value'] ?? 'لون'),

                 FileUpload::make('image')
                 ->label('Main Image')
               ->required()
                    ->disk('product')
                    ->directory('') // إحنا بالفعل في المسار `/public/assets/images/category/` بسبب إعداد disk
                    ->preserveFilenames()
                    ->nullable()
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context) => $context === 'create')
                    ->getUploadedFileNameForStorageUsing(function ($file) {
                     return $file->getClientOriginalName(); // احفظ فقط اسم الملف
                 })
                 ->afterStateUpdated(function ($state, $component, $livewire) {
                        if (! $livewire->record) return;

                        $oldImage = $livewire->record->getRawOriginal('image'); // القيمة الخام من قاعدة البيانات

                       if ($oldImage && $state && $oldImage !== $state) {
                          Storage::disk('product')->delete($oldImage);
                      }
                 }),

                    FileUpload::make('otherImage')
                    ->label('Other Images')
                    ->disk('product')
                    ->directory('')
                    ->preserveFilenames()
                    ->multiple() // ← الصور المتعددة
                    ->reorderable() // ← لو عايز ترتب الصور
                    ->nullable()
                    ->dehydrated(fn ($state) => filled($state)) // يخزن فقط لما يكون فيه قيمة
                    ->required(fn (string $context) => $context === 'create')
                    ->getUploadedFileNameForStorageUsing(function ($file) {
                        return $file->getClientOriginalName(); // يحتفظ بالاسم الأصلي
                    })
                    ->afterStateUpdated(function ($state, $component, $livewire) {
                        if (! $livewire->record) return;

                       $oldImages = json_decode($livewire->record->getRawOriginal('otherImage'), true) ?? [];


                        // نحذف الصور اللي اتشالت يدويًا
                        if (is_array($oldImages) && is_array($state)) {
                            $deleted = collect($oldImages)->diff($state);
                            foreach ($deleted as $file) {
                                Storage::disk('product')->delete($file);
                            }
                        }
                    }),





            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                ->sortable(),
                TextColumn::make('category.name_en')
                ->label('Category Name'),
                TextColumn::make('name_ar')
                ->toggleable()
                ->searchable(),
                TextColumn::make('name_en')
                ->toggleable()
                ->searchable(),
                TextColumn::make('desc_ar')
                ->toggleable()
                ->searchable(),
                TextColumn::make('desc_en')
                ->toggleable()
                ->searchable(),
                TextColumn::make('main_price')
                ->toggleable()
                ->searchable(),
                TextColumn::make('price_discount')
                ->toggleable()
                ->searchable(),
                TextColumn::make('stock'),
                ImageColumn::make('image')
                ->label('image')
                ->getStateUsing(fn ($record) => $record->image) // هيرجع الرابط من Accessor اللي في الموديل
                ->height(50)
                ->width(50)
                ->circular()
                ->toggleable(),
                 TextColumn::make('created_at')
                ->label('published')
                ->sortable()
                ->searchable()
                ->dateTime('d-m-Y')
                ->toggleable(),
            ]) ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()->iconButton(),
                ActionsDeleteAction::make()->iconButton()
                ->before(function (\App\Models\product $record) {
             if ($record->getRawOriginal('image')) {
            $image = $record->getRawOriginal('image'); // ناخد الاسم الأصلي بدون getImageAttribute
            $imagePath = public_path('assets/images/product/' . $image);

            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
              }
            })



            ])
            ->headerActions([
                ExportAction::make()->exporter(ProductExporter::class)
                ->formats([
                    ExportFormat::Csv
                ])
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
