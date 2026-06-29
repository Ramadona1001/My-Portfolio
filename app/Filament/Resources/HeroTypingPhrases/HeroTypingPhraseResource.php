<?php

namespace App\Filament\Resources\HeroTypingPhrases;

use App\Filament\Resources\Concerns\HiddenFromNavigation;

use App\Filament\Resources\HeroTypingPhrases\Pages\CreateHeroTypingPhrase;
use App\Filament\Resources\HeroTypingPhrases\Pages\EditHeroTypingPhrase;
use App\Filament\Resources\HeroTypingPhrases\Pages\ListHeroTypingPhrases;
use App\Filament\Resources\HeroTypingPhrases\Schemas\HeroTypingPhraseForm;
use App\Filament\Resources\HeroTypingPhrases\Tables\HeroTypingPhrasesTable;
use App\Models\HeroTypingPhrase;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HeroTypingPhraseResource extends Resource
{
    use HiddenFromNavigation;

    protected static ?string $model = HeroTypingPhrase::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLanguage;

    protected static string|\UnitEnum|null $navigationGroup = 'Homepage';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return HeroTypingPhraseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HeroTypingPhrasesTable::configure($table);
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
            'index' => ListHeroTypingPhrases::route('/'),
            'create' => CreateHeroTypingPhrase::route('/create'),
            'edit' => EditHeroTypingPhrase::route('/{record}/edit'),
        ];
    }
}
