<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\dosen;
use App\Models\jabatan;
use Filament\Resources\Form;
use App\Models\dosen_jabatan;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\DosenJabatanResource\Pages;
use App\Filament\Resources\DosenJabatanResource\RelationManagers;

class DosenJabatanResource extends Resource
{
    protected static ?string $model = Dosen_Jabatan::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    protected static ?string $navigationLabel = '[relasi] Pejabat';

    protected static ?string $modelLabel = 'relasi antara Dosen & Jabatan';

    protected static ?string $navigationGroup = 'Dosen';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                ->schema([
                    Select::make('id_dosen')->label('dosen')
                    ->options(dosen::all()->pluck('nama','id'))
                    ->searchable(),
                    Select::make('id_jabatan')->label('jabatan')
                    ->options(jabatan::all()->pluck('jabatan','id'))
                    ->searchable(),
                    TextInput::make('dari_tahun')->integer(),
                    TextInput::make('sampai_tahun')->integer()
            ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('dosen.nama')->searchable()->sortable(),
                TextColumn::make('jabatan.jabatan')->searchable()->sortable(),
                TextColumn::make('dari_tahun'),
                TextColumn::make('sampai_tahun'),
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
            'index' => Pages\ListDosenJabatans::route('/'),
            'create' => Pages\CreateDosenJabatan::route('/create'),
            'edit' => Pages\EditDosenJabatan::route('/{record}/edit'),
        ];
    }    
}
