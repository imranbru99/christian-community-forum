<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ForumThreadResource\Pages;
use App\Models\ForumThread;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ForumThreadResource extends Resource
{
    protected static ?string $model = ForumThread::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationLabel = 'Forum';

    protected static ?string $modelLabel = 'Christian Community Forum';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('thread_title')->label('Thread')->required()->maxLength(180),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\TextInput::make('ministry')->label('Ministry')->required()->maxLength(180),
                Forms\Components\TextInput::make('author_name')->label('Author')->required()->maxLength(180),
                Forms\Components\Toggle::make('closed')->label('Closed'),
                Forms\Components\TextInput::make('replies')->label('Replies')->numeric(),
                Forms\Components\Textarea::make('moderator_note')->label('Moderator note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('thread_title')->label('Thread')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('ministry')->label('Ministry')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('author_name')->label('Author')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('closed')->label('Closed')->boolean(),
                Tables\Columns\TextColumn::make('replies')->label('Replies')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('moderator_note')->label('Moderator note')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
