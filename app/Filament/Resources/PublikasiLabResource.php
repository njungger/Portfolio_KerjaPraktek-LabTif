<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\publikasi;
use App\Models\laboratorium;
use App\Models\Publikasi_Lab;
use Filament\Resources\Form;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PublikasiLabResource\Pages;
use App\Filament\Resources\PublikasiLabResource\RelationManagers;

class PublikasiLabResource extends Resource
{
    protected static ?string $model = Publikasi_Lab::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    protected static ?string $navigationLabel = '[relasi] Publikasi-Laboratorium';

    protected static ?string $modelLabel = 'relasi antara Publikasi & Laboratorium';

    protected static ?string $navigationGroup = 'Publikasi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                ->schema([
                    Select::make('id_lab')->label('laboratorium')
                    ->options(laboratorium::all()->pluck('nama_lab','id'))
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
                TextColumn::make('laboratorium.nama_lab')->searchable()->sortable(),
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
            'index' => Pages\ListPublikasiLabs::route('/'),
            'create' => Pages\CreatePublikasiLab::route('/create'),
            'edit' => Pages\EditPublikasiLab::route('/{record}/edit'),
        ];
    }    
}
