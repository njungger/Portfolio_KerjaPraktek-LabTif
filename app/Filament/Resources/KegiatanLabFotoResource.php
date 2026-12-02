<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\kegiatan_lab;
use Filament\Resources\Form;
use Filament\Resources\Table;
use App\Models\kegiatan_lab_foto;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\KegiatanLabFotoResource\Pages;
use App\Filament\Resources\KegiatanLabFotoResource\RelationManagers;

class KegiatanLabFotoResource extends Resource
{
    protected static ?string $model = kegiatan_lab_foto::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    protected static ?string $navigationLabel = '[relasi] Foto-Kegiatan-Laboratorium';

    protected static ?string $modelLabel = 'relasi antara foto dan kegiatan laboratorium';

    protected static ?string $navigationGroup = 'Kegiatan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                    ->schema([
                Select::make('id_kegiatan_lab')->label('Kegiatan')
                            ->options(kegiatan_lab::all()->pluck('nama_kegiatan','id'))
                            ->searchable(),
                FileUpload::make('foto')
                            ->label('Foto Kegiatan')
                            ->image()
                            ->disk('public'),
                TextInput::make('keterangan')->label('Keterangan Foto'),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto'),
                TextColumn::make('kegiatan_lab.nama_kegiatan')->searchable(),
                TextColumn::make('keterangan'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListKegiatanLabFotos::route('/'),
            'create' => Pages\CreateKegiatanLabFoto::route('/create'),
            'edit' => Pages\EditKegiatanLabFoto::route('/{record}/edit'),
        ];
    }    
}
