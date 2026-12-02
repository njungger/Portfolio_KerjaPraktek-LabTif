<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\kegiatan;
use App\Models\Kegiatan_Lab;
use App\Models\laboratorium;
use Filament\Resources\Form;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\KegiatanLabResource\Pages;
use App\Filament\Resources\KegiatanLabResource\RelationManagers;
use App\Filament\Resources\KegiatanLabResource\RelationManagers\KegiatanLabFotoRelationManager;

class KegiatanLabResource extends Resource
{
    protected static ?string $model = Kegiatan_Lab::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    protected static ?string $navigationLabel = '[relasi] Kegiatan-Laboratorium';

    protected static ?string $modelLabel = 'relasi antara Kegiatan & Laboratorium';

    protected static ?string $navigationGroup = 'Kegiatan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                ->schema([
                    Select::make('id_lab')->label('laboratorium')
                    ->options(laboratorium::all()->pluck('nama_lab','id'))
                    ->searchable(),
                    Select::make('id_kegiatan')->label('kegiatan')
                    ->options(kegiatan::all()->pluck('kategori_kegiatan','id'))
                    ->searchable(),
                    TextInput::make('nama_kegiatan'),
                    DatePicker::make('tanggal'),

                    Repeater::make('kegiatan_lab_foto') // name should match the relation or can be a custom name
                    ->relationship('kegiatan_lab_foto') // assuming you have defined this relation in the model
                    ->schema([
                        FileUpload::make('foto')->label('Foto')->image(),
                        TextInput::make('keterangan')->label('Keterangan'),
                    ])
                    ->label('Foto Kegiatan')
                    ->createItemButtonLabel('Tambah Foto')
                    ->minItems(1) // Optionally set minimum required items
                    ->columns(2) // Optional: display 2 fields per row
                    ->collapsible(), // Allow collapsing the repeater items
            ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('laboratorium.nama_lab')->limit(15)->searchable()->sortable(),
                TextColumn::make('kegiatan.kategori_kegiatan')->limit(20)->label('kategori kegiatan')->searchable()->sortable(),
                TextColumn::make('nama_kegiatan')->limit(40),
                TextColumn::make('tanggal'),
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
            KegiatanLabFotoRelationManager::class
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKegiatanLabs::route('/'),
            'create' => Pages\CreateKegiatanLab::route('/create'),
            'edit' => Pages\EditKegiatanLab::route('/{record}/edit'),
            'view' => Pages\View::route('/{record}')
        ];
    }    
}
