<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\Buku;
use Filament\Tables;
use App\Models\dosen;
use App\Models\laboratorium;
use Filament\Resources\Form;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\BukuResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\BukuResource\RelationManagers;
use App\Filament\Resources\BukuResource\RelationManagers\BukuLabRelationManager;
use App\Filament\Resources\BukuResource\RelationManagers\BukuPenulisRelationManager;

class BukuResource extends Resource
{
    protected static ?string $model = Buku::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Buku';

    protected static ?string $modelLabel = 'Buku';

    protected static ?string $navigationGroup = 'Buku';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                    ->schema([
                        TextInput::make('isbn')->integer()->required(),
                        TextInput::make('judul_buku'),
                        DatePicker::make('tanggal'),
                        TextInput::make('kota'),
                        Section::make('laboratorium')
                        ->description('labortarium asal penerbitan buku')
                        ->schema([
                            Select::make('id_lab')->label('laboratorium')
                            // ->relationship(name: '', titelAttribute: '')
                            ->options(laboratorium::all()->pluck('nama_lab','id'))
                            ->preload()
                            ->searchable(),
                        ]),
                        Section::make('penulis')
                        ->description('penulis dari buku')
                        ->schema([
                            Select::make('id_dosen')->label('dosen')
                            ->options(dosen::all()->pluck('nama','id'))
                            ->multiple()
                            ->preload()
                            ->searchable(),
                        ])
                    ])
                    
                    
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('isbn'),
                TextColumn::make('judul_buku')->searchable(),
                TextColumn::make('tanggal')->sortable(),
                TextColumn::make('kota'),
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
           BukuPenulisRelationManager::class
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBukus::route('/'),
            'create' => Pages\CreateBuku::route('/create'),
            'edit' => Pages\EditBuku::route('/{record}/edit'),
            'view' => Pages\ViewBuku::route('/{record}'),
        ];
    }    
}
