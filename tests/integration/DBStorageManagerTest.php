<?php

namespace Tests\Integration;

use Tests\LaravelTestCase;
use DocumentStore\DBStorageManager;
use DocumentStore\Models\File;

class DBStorageManagerTest extends LaravelTestCase
{
    public function testCreate()
    {
        $dbStorageManager = new DBStorageManager;
        $result = $dbStorageManager->create((object) [
            "path_lower" => "/homework/math/prime_numbers.txt",
            "rev" => "a1c10ce0dd78"
        ]);
        $this->assertTrue($result);
        $file = File::find(1);
        $revision = $file->revisions->first();
        $this->assertEquals('/homework/math/prime_numbers.txt', $file->path);
        $this->assertEquals('a1c10ce0dd78', $revision->rev);
        $this->assertEquals('C', $revision->type);
        $this->assertEquals($file->revision_id, $revision->id);
    }

    public function testUpdate()
    {
        $dbStorageManager = new DBStorageManager;
        $result = $dbStorageManager->create((object) [
            "path_lower" => "/homework/math/prime_numbers.txt",
            "rev" => "a1c10ce0dd78"
        ]);
        $this->assertTrue($result);
        $result = $dbStorageManager->update((object) [
            "path_lower" => "/homework/math/prime_numbers.txt",
            "rev" => "a1c10ce0dd79"
        ]);
        $this->assertTrue($result);
        $file = File::find(1);
        $revisions = $file->revisions;
        $this->assertEquals('a1c10ce0dd78', $revisions[0]->rev);
        $this->assertEquals('C', $revisions[0]->type);
        $this->assertEquals('a1c10ce0dd79', $revisions[1]->rev);
        $this->assertEquals('U', $revisions[1]->type);
        $this->assertEquals($file->revision_id, $revisions[1]->id);
    }

    public function testRestoreAndRevisions()
    {
        $dbStorageManager = new DBStorageManager;
        $dbStorageManager->create((object) [
            "path_lower" => "/homework/math/prime_numbers.txt",
            "rev" => "a1c10ce0dd78"
        ]);
        $dbStorageManager->update((object) [
            "path_lower" => "/homework/math/prime_numbers.txt",
            "rev" => "a1c10ce0dd79"
        ]);
        $file = File::find(1);
        $revisions = $file->revisions;
        $this->assertEquals($file->revision_id, $revisions[1]->id);

        $dbStorageManager->restore((object) [
            "path_lower" => "/homework/math/prime_numbers.txt"
        ], "a1c10ce0dd78");
        $file = File::find(1);
        $this->assertEquals($file->revision_id, $revisions[0]->id);

        $revisions = $dbStorageManager->revisions("/homework/math/prime_numbers.txt");
        $this->assertEquals(2, sizeof($revisions));
        $this->assertTrue($revisions[0]['current']);
    }
}
