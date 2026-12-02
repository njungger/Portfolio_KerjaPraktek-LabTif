<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\buku;
use Filament\Tables;
use App\Models\buku_lab;
use App\Models\laboratorium;
use Filament\Resources\Form;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\BukuLabResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\BukuLabResource\RelationManagers;

class BukuLabResource extends Resource
{
    protected static ?string $model = buku_lab::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    protected static ?string $navigationLabel = '[relasi] Buku-Laboratorium';

    protected static ?string $modelLabel = 'relasi antara Buku & Laboratorium';

    protected static ?string $navigationGroup = 'Buku';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                ->schema([
                    Select::make('id_lab')->label('laboratorium')
                    ->options(laboratorium::all()->pluck('nama_lab','id'))
                    ->searchable(),
                    Select::make('id_buku')->label('buku')
                    ->options(buku::all()->pluck('judul_buku','id'))
                    ->searchable()
            ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('laboratorium.nama_lab')->sortable()->searchable(),
                TextColumn::make('buku.judul_buku')->sortable()->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
            // ->bulkActions([
            //     Tables\Actions\DeleteBulkAction::make(),
            // ]);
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
            'index' => Pages\ListBukuLabs::route('/'),
            'create' => Pages\CreateBukuLab::route('/create'),
            'edit' => Pages\EditBukuLab::route('/{record}/edit'),
        ];
    }    
}
