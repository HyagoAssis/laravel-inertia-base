<?php

use App\Jobs\ExampleJob;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;

test('example job is pushed to the queue', function () {
    Queue::fake();

    ExampleJob::dispatch('hello');

    Queue::assertPushed(ExampleJob::class, fn (ExampleJob $job) => $job->message === 'hello');
});

test('example job logs the message when handled', function () {
    Log::spy();

    (new ExampleJob('hello'))->handle();

    Log::shouldHaveReceived('info')->once()->with('ExampleJob processed', ['message' => 'hello']);
});

test('example job is stored in the database queue', function () {
    config(['queue.default' => 'database']);

    ExampleJob::dispatch('hello');

    $this->assertDatabaseCount('jobs', 1);
});
