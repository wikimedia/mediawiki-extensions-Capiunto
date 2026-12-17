<?php

namespace Capiunto\Test;

use MediaWiki\Extension\Scribunto\Engines\LuaCommon\LuaEngine;
use MediaWiki\Extension\Scribunto\Tests\Engines\LuaCommon\LuaEngineTestBase;

/**
 * A basic Infobox output test
 *
 * @license GPL-2.0-or-later
 *
 * @author Marius Hoch < hoo@online.de >
 * @coversNothing Covers lua code
 */
class BasicRowTest extends LuaEngineTestBase {
	public static function provideLuaData(): array {
		// We need this to override the defaults in LuaEngineTestBase
		return [
			[ 'a', 'b', 'c' ]
		];
	}

	/**
	 * @dataProvider provideLuaData
	 */
	public function testLua( $key, $testName, $expected ) {
		$this->assertTrue( true );
	}

	public function testOutput() {
		/** @var LuaEngine $engine */
		$engine = $this->getEngine();
		$interpreter = $engine->getInterpreter();

		$lua = file_get_contents( __DIR__ . '/BasicRowTest.lua' );

		[ $box ] = $interpreter->callFunction(
			$interpreter->loadString( $lua, 'Basic infobox integration test' )
		);

		$this->assertStringContainsString(
			'<table class="mw-capiunto-infobox" cellspacing="3"><caption>',
			$box,
			"Basic row infobox integration test didn't create expected html"
		);
	}

}
