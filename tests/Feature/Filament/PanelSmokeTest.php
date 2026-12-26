<?php

use App\Filament\Resources\Candidates\CandidateResource;
use App\Filament\Resources\Emails\EmailResource;
use App\Filament\Resources\Positions\PositionResource;
use App\Filament\Resources\Tags\TagsResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Candidate;
use App\Models\Email;
use App\Models\Position;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Spatie\Tags\Tag;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    Storage::fake('s3');
    config(['media-library.disk_name' => 'public']);

    Filament::setCurrentPanel('admin');
});

it('renders the login page for guests', function () {
    $this->get(Filament::getLoginUrl())->assertSuccessful();
});

it('renders the dashboard and every resource page with factory data', function () {
    $this->actingAs(User::factory()->create(['email' => 'staff@pixalink.io']));

    $position = Position::factory()->create();
    $candidate = Candidate::factory()->create(['position_id' => $position->id]);
    $email = Email::factory()->create(['position_id' => $position->id]);
    $user = User::factory()->create();
    Tag::findOrCreate('Laravel');

    $urls = [
        Filament::getUrl(),
        CandidateResource::getUrl('index'),
        CandidateResource::getUrl('create'),
        CandidateResource::getUrl('edit', ['record' => $candidate]),
        CandidateResource::getUrl('view', ['record' => $candidate]),
        PositionResource::getUrl('index'),
        PositionResource::getUrl('create'),
        PositionResource::getUrl('edit', ['record' => $position]),
        PositionResource::getUrl('view', ['record' => $position]),
        EmailResource::getUrl('index'),
        EmailResource::getUrl('create'),
        EmailResource::getUrl('edit', ['record' => $email]),
        TagsResource::getUrl('index'),
        UserResource::getUrl('index'),
        UserResource::getUrl('create'),
        UserResource::getUrl('edit', ['record' => $user]),
    ];

    foreach ($urls as $url) {
        $this->get($url)->assertSuccessful();
    }
});
