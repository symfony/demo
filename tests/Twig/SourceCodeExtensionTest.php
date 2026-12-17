<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Tests\Twig;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SourceCodeExtensionTest extends WebTestCase
{
    public function testErrorPageDoesNotShowTheControllerOfThePreviousRequest(): void
    {
        // without debug, errors are rendered with the templates of the application
        $client = static::createClient(['debug' => false]);
        // keep the same kernel between requests, as application servers like FrankenPHP do in worker mode
        $client->disableReboot();

        $client->request('GET', '/en/blog/');
        $this->assertSelectorExists('#controller-code .file-link');

        $client->request('GET', '/en/this-page-does-not-exist');
        $this->assertResponseStatusCodeSame(404);
        $this->assertSelectorNotExists('#controller-code .file-link');
    }
}
