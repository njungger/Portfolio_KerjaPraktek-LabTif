<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\dosen;
use App\Models\Publikasi;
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
use App\Filament\Resources\PublikasiResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PublikasiResource\RelationManagers;

class PublikasiResource extends Resource
{
    protected static ?string $model = Publikasi::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationLabel = 'Publikasi';

    protected static ?string $modelLabel = 'Publikasi';

    protected static ?string $navigationGroup = 'Publikasi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                ->schema([
                    TextInput::make('judul_publikasi'),
                    DatePicker::make('tanggal'),
                    TextInput::make('link_scopus')->label('Scopus'),
                    TextInput::make('link_googleScholar')->label('Google Scholar'),
                    TextInput::make('link_sinta')->label('Sinta'),
                    Section::make('penulis')
                    ->description('penulis publikasi')
                    ->schema([
                        Select::make('id_dosen')->label('penulis')
                        ->options(dosen::all()->pluck('nama','id'))
                        ->multiple()
                        ->preload()
                        ->searchable(),
                    ]),
                    Section::make('laboratorium')
                    ->description('laboratorium asal publikasi terbit')
                    ->schema([
                        Select::make('id_lab')->label('laboratorium')
                        ->options(laboratorium::all()->pluck('nama_lab','id'))
                        ->searchable(),
                    ])
            ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul_publikasi')->searchable(),
                TextColumn::make('tanggal')->sortable(),
                TextColumn::make('link_scopus')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('link_googleScholar')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('link_sinta')->toggleable(isToggledHiddenByDefault: true)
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
            'index' => Pages\ListPublikasis::route('/'),
            'create' => Pages\CreatePublikasi::route('/create'),
            'edit' => Pages\EditPublikasi::route('/{record}/edit'),
        ];
    }    
}
