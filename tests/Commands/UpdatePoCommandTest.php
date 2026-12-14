<?php
/**
 * Test of MakePotCommand
 */

declare(strict_types=1);

namespace lloc\ComposerI18nScriptsTests\Commands;

use lloc\ComposerI18nScripts\Commands\UpdatePoCommand;
use lloc\ComposerI18nScripts\ShellRunner;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Application;

#[CoversClass( UpdatePoCommand::class )]
class UpdatePoCommandTest extends TestCase {

	protected Application $application;

	protected function setUp(): void {
		$runner = $this->createStub( ShellRunner::class );
		$runner->method( 'exec' )
			->willReturnCallback(
				function ( $cmd, &$output, &$exit_code ) {
					$output    = array( 'Mocked .po update' );
					$exit_code = 0;
				}
			);

		$command = new UpdatePoCommand( $runner );

		$this->application = new Application();
		$this->application->setAutoExit( false ); // Important for tests.
		$this->application->addCommand( $command );
	}

	public function testCommandIsRegisteredAndConfigured(): void {
		$command = $this->application->find( 'i18n:update-po' );

		$this->assertSame( 'i18n:update-po', $command->getName() );
		$this->assertNotEmpty( $command->getDescription() );
		$this->assertNotEmpty( $command->getHelp() );
	}
}
