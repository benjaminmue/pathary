<?php declare(strict_types=1);

namespace Tests\Unit\Movary\Domain\Movie;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Movary\Domain\Movie\MovieRepository;
use Movary\ValueObject\SortOrder;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * The hidden-person filter is appended after the search term condition. It has
 * to narrow the result, never widen it: a person with a settings row that is not
 * hidden must still be subject to the search term.
 */
#[CoversClass(MovieRepository::class)]
class MovieRepositoryPersonFilterTest extends TestCase
{
    private const int USER_ID = 1;

    private Connection $connection;

    private MovieRepository $subject;

    protected function setUp() : void
    {
        $this->connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
        $this->connection->executeStatement('CREATE TABLE movie (id INTEGER PRIMARY KEY)');
        $this->connection->executeStatement('CREATE TABLE movie_cast (movie_id INTEGER, person_id INTEGER)');
        $this->connection->executeStatement('CREATE TABLE movie_crew (movie_id INTEGER, person_id INTEGER, job TEXT)');
        $this->connection->executeStatement(
            'CREATE TABLE person (id INTEGER PRIMARY KEY, name TEXT, gender INTEGER, tmdb_poster_path TEXT, poster_path TEXT)',
        );
        $this->connection->executeStatement('CREATE TABLE movie_user_watch_dates (movie_id INTEGER, user_id INTEGER)');
        $this->connection->executeStatement(
            'CREATE TABLE user_person_settings (person_id INTEGER, user_id INTEGER, is_hidden_in_top_lists INTEGER)',
        );

        $this->connection->insert('movie', ['id' => 1]);
        $this->connection->insert('movie_user_watch_dates', ['movie_id' => 1, 'user_id' => self::USER_ID]);

        // Matches the search term, no settings row.
        $this->addPerson(1, 'Alice');
        // Matches the search term, hidden by the user: must be excluded.
        $this->addPerson(2, 'Alina', hidden: 1);
        // Does not match the search term but has a visible settings row: must be excluded.
        $this->addPerson(3, 'Bob', hidden: 0);

        $this->subject = new MovieRepository($this->connection);
    }

    public function testFetchActorsAppliesSearchTermToPersonsWithSettingsRow() : void
    {
        $actors = $this->subject->fetchActors(self::USER_ID, 10, 1, 'Ali', 'name', SortOrder::createAsc(), null, self::USER_ID);

        self::assertSame(['Alice'], array_column($actors, 'name'));
    }

    public function testFetchActorsCountAppliesSearchTermToPersonsWithSettingsRow() : void
    {
        self::assertSame(1, $this->subject->fetchActorsCount(self::USER_ID, 'Ali', null, self::USER_ID));
    }

    public function testFetchDirectorsAppliesSearchTermToPersonsWithSettingsRow() : void
    {
        $directors = $this->subject->fetchDirectors(self::USER_ID, 10, 1, 'Ali', 'name', SortOrder::createAsc(), null, self::USER_ID);

        self::assertSame(['Alice'], array_column($directors, 'name'));
    }

    public function testFetchDirectorsCountAppliesSearchTermToPersonsWithSettingsRow() : void
    {
        self::assertSame(1, $this->subject->fetchDirectorsCount(self::USER_ID, 'Ali', null, self::USER_ID));
    }

    public function testWithoutPersonFilterHiddenPersonsAreIncluded() : void
    {
        self::assertSame(2, $this->subject->fetchActorsCount(self::USER_ID, 'Ali'));
    }

    private function addPerson(int $id, string $name, ?int $hidden = null) : void
    {
        $this->connection->insert('person', ['id' => $id, 'name' => $name, 'gender' => 0]);
        $this->connection->insert('movie_cast', ['movie_id' => 1, 'person_id' => $id]);
        $this->connection->insert('movie_crew', ['movie_id' => 1, 'person_id' => $id, 'job' => 'Director']);

        if ($hidden !== null) {
            $this->connection->insert(
                'user_person_settings',
                ['person_id' => $id, 'user_id' => self::USER_ID, 'is_hidden_in_top_lists' => $hidden],
            );
        }
    }
}
