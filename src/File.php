<?php
declare(strict_types = 1);

namespace Innmind\Filesystem;

use Innmind\Filesystem\File\Content;
use Innmind\MediaType\MediaType;
use Innmind\Immutable\Identity;

/**
 * @psalm-immutable
 */
final class File
{
    /**
     * @param Identity<MediaType> $mediaType
     */
    private function __construct(
        private Name $name,
        private Content $content,
        private Identity $mediaType,
    ) {
    }

    /**
     * @psalm-pure
     *
     * @param MediaType|Identity<MediaType>|null $mediaType
     */
    #[\NoDiscard]
    public static function of(
        Name $name,
        Content $content,
        MediaType|Identity|null $mediaType = null,
    ): self {
        return new self(
            $name,
            $content,
            match (true) {
                \is_null($mediaType) => Identity::of(MediaType::null()),
                $mediaType instanceof MediaType => Identity::of($mediaType),
                default => $mediaType,
            },
        );
    }

    /**
     * @psalm-pure
     *
     * @param non-empty-string $name
     * @param MediaType|Identity<MediaType>|null $mediaType
     */
    #[\NoDiscard]
    public static function named(
        string $name,
        Content $content,
        MediaType|Identity|null $mediaType = null,
    ): self {
        return self::of(Name::of($name), $content, $mediaType);
    }

    #[\NoDiscard]
    public function name(): Name
    {
        return $this->name;
    }

    #[\NoDiscard]
    public function content(): Content
    {
        return $this->content;
    }

    #[\NoDiscard]
    public function mediaType(): MediaType
    {
        return $this->mediaType->unwrap();
    }

    #[\NoDiscard]
    public function rename(Name $name): self
    {
        return new self($name, $this->content, $this->mediaType);
    }

    #[\NoDiscard]
    public function withContent(Content $content, ?MediaType $mediaType = null): self
    {
        return self::of(
            $this->name,
            $content,
            $mediaType ?? $this->mediaType,
        );
    }

    /**
     * @param callable(Content): Content $map
     */
    #[\NoDiscard]
    public function mapContent(callable $map): self
    {
        /** @psalm-suppress ImpureFunctionCall */
        return new self(
            $this->name,
            $map($this->content),
            $this->mediaType,
        );
    }
}
