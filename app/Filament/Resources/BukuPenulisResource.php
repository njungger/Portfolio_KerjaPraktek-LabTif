<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\buku;
use Filament\Tables;
use App\Models\dosen;
use App\Models\buku_penulis;
use Filament\Resources\Form;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\BukuPenulisResource\Pages;
use App\Filament\Resources\BukuPenulisResource\RelationManagers;

class BukuPenulisResource extends Resource
{
    protected static ?string $model = buku_penulis::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    protected static ?string $navigationLabel = '[relasi] Buku-Penulis';

    protected static ?string $modelLabel = 'relasi antara Buku & Penulis';

    protected static ?string $navigationGroup = 'Buku';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                ->schema([
                    Select::make('id_dosen')->label('dosen')
                    ->options(dosen::all()->pluck('nama','id'))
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
                TextColumn::make('dosen.nama')->searchable()->sortable(),
                TextColumn::make('buku.judul_buku')->searchable()->sortable()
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
            'index' => Pages\ListBukuPenulis::route('/'),
            'create' => Pages\CreateBukuPenulis::route('/create'),
            'edit' => Pages\EditBukuPenulis::route('/{record}/edit'),
        ];
    }    
}
