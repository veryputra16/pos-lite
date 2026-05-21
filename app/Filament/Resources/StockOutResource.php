<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StockOutResource\Pages;
use App\Filament\Resources\StockOutResource\RelationManagers;
use App\Models\StockMovement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StockOutResource extends Resource
{
    protected static ?string $model = StockMovement::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-up-circle';

    protected static ?string $navigationGroup = 'Stock';

    protected static ?string $navigationLabel = 'Stock Out';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('product_id')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('qty')
                    ->numeric()
                    ->required(),

                Forms\Components\Textarea::make('note')
                    ->rows(3),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('product.name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('qty'),

                Tables\Columns\TextColumn::make('note')
                    ->limit(30),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y H:i'),

            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageStockOuts::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('type', 'out');
    }

    protected static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = 'out';

        $data['created_by'] = auth()->id();

        $data['created_at'] = now();

        return $data;
    }
}
