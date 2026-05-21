<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),

                Forms\Components\TextInput::make('barcode')
                    ->unique(ignoreRecord: true)
                    ->maxLength(100)
                    ->helperText('Scan barcode atau input manual')
                    ->nullable(),

                Forms\Components\TextInput::make('name')
                    ->required(),

                Forms\Components\TextInput::make('unit')
                    ->required(),

                Forms\Components\TextInput::make('purchase_price')
                    ->numeric()
                    ->required(),

                Forms\Components\TextInput::make('selling_price')
                    ->numeric()
                    ->required(),

                Forms\Components\TextInput::make('stock')
                    ->numeric()
                    ->default(0),

                Forms\Components\TextInput::make('minimum_stock')
                    ->numeric()
                    ->default(0),

                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->directory('products')
                    ->imagePreviewHeight('150')
                    ->nullable()
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('1:1'),

                Forms\Components\Toggle::make('is_active')
                    ->default(true),

                Forms\Components\Textarea::make('description'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\ImageColumn::make('image')
                ->disk('public'),

                Tables\Columns\TextColumn::make('barcode')
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('category.name'),

                Tables\Columns\TextColumn::make('selling_price')
                    ->money('IDR'),

                Tables\Columns\TextColumn::make('stock'),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),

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
