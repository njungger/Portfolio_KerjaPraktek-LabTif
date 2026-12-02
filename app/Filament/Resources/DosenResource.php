<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Dosen;
use App\Models\jabatan;
use App\Models\jenjang;
use App\Models\universitas;
use App\Models\laboratorium;
use Filament\Resources\Form;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\DosenResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\DosenResource\RelationManagers;
use App\Filament\Resources\DosenResource\RelationManagers\BukuPenulisRelationManager;
use App\Filament\Resources\DosenResource\RelationManagers\DosenJabatanRelationManager;

class DosenResource extends Resource
{
    protected static ?string $model = Dosen::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Dosen';

    protected static ?string $modelLabel = 'Dosen';

    protected static ?string $navigationGroup = 'Dosen';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                    ->schema([
                        TextInput::make('nip')->integer(),
                        TextInput::make('nama'),
                        TextInput::make('email')->email(),
                        Select::make('jenjang')->options([
                            's1' => 's1',
                            's2' => 's2',
                            's3' => 's3'
                        ])
                        ->preload(),
                        TextInput::make('universitas'),
                        TextInput::make('akun_scopus'),
                        TextInput::make('akun_googleScholar'),
                        TextInput::make('akun_sinta'),
                        FileUpload::make('foto')
                            ->label('Foto Dosen')
                            ->image()
                            ->disk('public'),
                        Section::make('jabatan')
                        ->description('jabatan dosen')
                        ->schema([
                            Select::make('id_jabatan')->label('jabatan')
                            ->options(jabatan::all()->pluck('jabatan','id'))
                            ->searchable(),
                            TextInput::make('dari_tahun')->integer(),
                            TextInput::make('sampai_tahun')->integer()
                        ]),
                        Section::make('laboratorium')
                        ->description('laboratorium dosen')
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
                ImageColumn::make('foto')->circular(),
                TextColumn::make('nip'),
                TextColumn::make('nama')->searchable(),
                TextColumn::make('email')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('jenjang')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('universitas')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('laboratorium.nama_lab'),
                TextColumn::make('akun_scopus')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('akun_googleScholar')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('akun_sinta')->toggleable(isToggledHiddenByDefault: true)                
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
            DosenJabatanRelationManager::class,
            BukuPenulisRelationManager::class
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDosens::route('/'),
            'create' => Pages\CreateDosen::route('/create'),
            'edit' => Pages\EditDosen::route('/{record}/edit'),
            'view' => Pages\ViewDosen::route('/{record}')
        ];
    }    
}
