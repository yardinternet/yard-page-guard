<?php

declare(strict_types=1);

namespace Yard\PageGuard\Tests\Meta;

use WP_Mock;
use Yard\PageGuard\Meta\Meta;
use Yard\PageGuard\Tests\TestCase;

class MetaTest extends TestCase
{
	protected function setUp(): void
	{
		WP_Mock::setUp();
	}

	protected function tearDown(): void
	{
		WP_Mock::tearDown();
	}

	public function testKeepsMailSentDatesOutOfRest(): void
	{
		$showInRest = [];

		WP_Mock::userFunction('wp_parse_args', ['return' => fn ($args, $defaults) => array_merge($defaults, $args)]);
		WP_Mock::userFunction('register_post_meta', [
			'return' => function ($postType, $key, $config) use (&$showInRest) {
				$showInRest[$key] = $config['show_in_rest'];

				return true;
			},
		]);

		(new Meta())->registerMeta();

		$this->assertFalse($showInRest[Meta::REVIEW_MAIL_SENT_DATE]);
		$this->assertFalse($showInRest[Meta::REMINDER_MAIL_SENT_DATE]);
		$this->assertNotFalse($showInRest[Meta::REVIEW_DATE]);
	}
}
