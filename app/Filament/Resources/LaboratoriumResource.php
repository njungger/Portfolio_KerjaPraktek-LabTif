<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\laboratorium;
use Filament\Resources\Form;
use Filament\Resources\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Forms\Components;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\LaboratoriumResource\Pages;
use App\Filament\Resources\LaboratoriumResource\RelationManagers;
use App\Filament\Resources\LaboratoriumResource\RelationManagers\DosenRelationManager;
use App\Filament\Resources\LaboratoriumResource\RelationManagers\RisetRelationManager;
use App\Filament\Resources\LaboratoriumResource\RelationManagers\BukuLabRelationManager;
use App\Filament\Resources\LaboratoriumResource\RelationManagers\MataKuliahRelationManager;
use App\Filament\Resources\LaboratoriumResource\RelationManagers\PengabdianRelationManager;
use App\Filament\Resources\LaboratoriumResource\RelationManagers\KegiatanLabRelationManager;
use App\Filament\Resources\LaboratoriumResource\RelationManagers\FasilitasLabRelationManager;
use App\Filament\Resources\LaboratoriumResource\RelationManagers\PublikasiLabRelationManager;

class LaboratoriumResource extends Resource
{
    protected static ?string $model = laboratorium::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationLabel = 'Laboratorium';

    protected static ?string $modelLabel = 'Laboratorium';

    protected static ?string $navigationGroup = 'Laboratorium';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                    ->schema([
                        TextInput::make('nama_lab'),
                        RichEditor::make('deskripsi')
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_lab')->sortable()->searchable(),
                TextColumn::make('deskripsi')->limit(65)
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
            PengabdianRelationManager::class,
            RisetRelationManager::class,
            BukuLabRelationManager::class,
            PublikasiLabRelationManager::class,
            FasilitasLabRelationManager::class,
            KegiatanLabRelationManager::class,
            DosenRelationManager::class,
            MataKuliahRelationManager::class
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLaboratoria::route('/'),
            'create' => Pages\CreateLaboratorium::route('/create'),
            'edit' => Pages\EditLaboratorium::route('/{record}/edit'),
            'view' => Pages\ViewLaboratorium::route('/{record}')
        ];
    }    
}
