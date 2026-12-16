<?php

namespace Spatie\YamlFrontMatter\Tests;

use PHPUnit\Framework\TestCase;
use Spatie\YamlFrontMatter\Document;
use Spatie\YamlFrontMatter\YamlFrontMatter;

class YamlFrontMatterTest extends TestCase
{
    /**
     * @test
     * @dataProvider documentProvider
     */
    public function it_can_parse_front_matter($contents, $expectedMatter, $expectedBody)
    {
        $document = YamlFrontMatter::parse($contents);

        $this->assertInstanceOf(Document::class, $document);

        $this->assertEquals($expectedMatter, $document->matter());

        foreach ($expectedBody as $str) {
            $this->assertStringContainsString($str, $document->body());
        }

        if (empty($expectedBody)) {
            $this->assertEmpty($document->body());
        }
    }

    public function documentProvider()
    {
        return [
            // Valid front matter
            [
                "---\nfoo: bar\n---\n\nLorem ipsum.",
                ['foo' => 'bar'],
                ['Lorem ipsum.'],
            ],
            // Invalid front matter
            [
                "---\nfoo: bar\n--\n\nLorem ipsum.",
                [],
                [
                    'foo: bar',
                    'Lorem ipsum.',
                ],
            ],
            // Empty body
            [
                "---\nfoo: bar\n---\n",
                ['foo' => 'bar'],
                [],
            ],
            // No newline
            [
                "---\nfoo: bar\n---",
                ['foo' => 'bar'],
                [],
            ],
            // Delimiter in matter
            [
                "---\nfoo: ---bar\n---",
                ['foo' => '---bar'],
                [],
            ],
            // Horizontal rules in a document without front matter
            [
                "Intro\n\n---\n\nfoo: bar\n\n---\n\nLorem ipsum.",
                [],
                [
                    'Intro',
                    'foo: bar',
                    'Lorem ipsum.',
                ],
            ],
        ];
    }

    /** @test */
    public function it_can_parse_front_matter_from_a_file()
    {
        $document = YamlFrontMatter::parseFile(__DIR__.'/document.md');

        $this->assertInstanceOf(Document::class, $document);
        $this->assertEquals(['foo' => 'bar'], $document->matter());
        $this->assertStringContainsString('Lorem ipsum.', $document->body());
    }

    /** @test */
    public function it_can_parse_front_matter_after_a_byte_order_mark_on_its_own_line()
    {
        $contents = "\xEF\xBB\xBF\n---\nfoo: bar\n---\n\nLorem ipsum.";

        $document = YamlFrontMatter::parse($contents);

        $this->assertSame(['foo' => 'bar'], $document->matter());
        $this->assertSame("\nLorem ipsum.", $document->body());
    }
}
