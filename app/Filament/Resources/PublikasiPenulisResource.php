<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\dosen;
use App\Models\publikasi;
use Filament\Resources\Form;
use Filament\Resources\Table;
use App\Models\Publikasi_Penulis;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PublikasiPenulisResource\Pages;
use App\Filament\Resources\PublikasiPenulisResource\RelationManagers;

class PublikasiPenulisResource extends Resource
{
    protected static ?string $model = Publikasi_Penulis::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    protected static ?string $navigationLabel = '[relasi] Publikasi-Penulis';

    protected static ?string $modelLabel = 'relasi antara Publikasi & Penulis';

    protected static ?string $navigationGroup = 'Publikasi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                ->schema([
                    Select::make('id_dosen')->label('dosen')
                    ->options(dosen::all()->pluck('nama','id'))
                    ->searchable(),
                    Select::make('id_publikasi')->label('publikasi')
                    ->options(publikasi::all()->pluck('judul_publikasi','id'))
                    ->searchable()
            ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('dosen.nama')->searchable()->sortable(),
                TextColumn::make('publikasi.judul_publikasi')->searchable()->sortable()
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
            'index' => Pages\ListPublikasiPenulis::route('/'),
            'create' => Pages\CreatePublikasiPenulis::route('/create'),
            'edit' => Pages\EditPublikasiPenulis::route('/{record}/edit'),
        ];
    }    
}
