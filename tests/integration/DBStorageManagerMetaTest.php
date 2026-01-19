<?php

namespace Tests\Integration;

use Tests\LaravelTestCase;
use Tests\Meta;
use Tests\User;
use DocumentStore\DBStorageManager;
use DocumentStore\Models\File;
use Illuminate\Support\Facades\App;

class DBStorageManagerMetaTest extends LaravelTestCase
{

    protected function setUp(): void
    {
        parent::setUp();
        
        // Run test-specific migrations
        $this->loadMigrationsFrom(realpath(__DIR__.'/../migrations'));
    }

    public function testCreateWithMeta()
    {
        $user = new User;
        $user->name = "test_user";
        $user->save();

        $meta = new Meta;
        $meta->user_id = $user->id;

        $dbStorageManager = App::make('DocumentStore\\DBStorageManager');
        $result = $dbStorageManager->create((object) [
            "path_lower" => "/homework/math/prime_numbers.txt",
            "rev" => "a1c10ce0dd78"
        ], $meta);
        $this->assertTrue($result);
        $file = File::find(1);
        $revision = $file->revisions->first();        
        $this->assertEquals($revision->meta->user_id, $user->id);
    }

    public function testRevisionsWithMeta()
    {

        $user = new User;
        $user->name = "admin";
        $user->save();

        $meta = new Meta;
        $meta->user_id = $user->id;

        $dbStorageManager = App::make('DocumentStore\\DBStorageManager');
        $result = $dbStorageManager->create((object) [
            "path_lower" => "/homework/math/prime_numbers.txt",
            "rev" => "a1c10ce0dd78"
        ], $meta);
        $this->assertTrue($result);
        $revisions = $dbStorageManager->revisions("/homework/math/prime_numbers.txt", ['meta.user']);
        $this->assertEquals($revisions[0]['meta']['user_id'], $user->id);
        $this->assertEquals($revisions[0]['meta']['user']['name'], "admin");
    }
}
