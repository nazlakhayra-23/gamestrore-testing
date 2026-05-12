<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\GameModel;

class GameModelTest extends TestCase
{
    public function testGameModelStoresData(): void
    {
        $game = new GameModel(
            1,
            'GTA V',
            299.99
        );

        $this->assertEquals(
            'GTA V',
            $game->getTitle()
        );

        $this->assertEquals(
            299.99,
            $game->getPrice()
        );
    }

    public function testGameModelToArray(): void
    {
        $game = new GameModel(
            1,
            'Cyberpunk',
            500
        );

        $array = $game->toArray();

        $this->assertEquals(
            'Cyberpunk',
            $array['title']
        );
    }

    public function testGameModelFromArray(): void
    {
        $data = [
            'id' => 1,
            'title' => 'RDR 2',
            'price' => 400,
            'genre' => 'Action'
        ];

        $game = GameModel::fromArray($data);

        $this->assertEquals(
            'RDR 2',
            $game->getTitle()
        );
    }
}