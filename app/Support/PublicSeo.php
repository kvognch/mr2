<?php

namespace App\Support;

final class PublicSeo
{
    private const PAGINATED_ROUTES = [
        'search.index', 'catalog.index', 'catalog.category', 'directions.index', 'directions.show',
        'blog.index', 'news.index',
    ];

    public static function canonicalUrl(): ?string
    {
        return self::isPaginationPage() ? null : request()->url();
    }

    public static function robots(): string
    {
        return request()->query() === [] || self::isPaginationPage() ? 'index, follow' : 'noindex, follow';
    }

    public static function title(string $title): string
    {
        $page = self::metadataPageNumber();

        return $page === null ? $title : $title.(request()->routeIs('blog.index', 'news.index') ? ' - Страница ' : ' - страница ').$page;
    }

    public static function description(string $description): string
    {
        $page = self::metadataPageNumber();

        if ($page === null) {
            return $description;
        }

        if (request()->routeIs('blog.index', 'news.index')) {
            return $description.' - Страница '.$page;
        }
        $suffix = 'Страница '.$page.'.';

        return trim($description) === '' ? $suffix : rtrim($description).' '.$suffix;
    }

    public static function ogUrl(): string
    {
        return self::canonicalUrl() ?? request()->fullUrl();
    }

    private static function isPaginationPage(): bool
    {
        return self::pageNumber() !== null
            && in_array(request()->route()?->getName(), self::PAGINATED_ROUTES, true);
    }

    private static function metadataPageNumber(): ?int
    {
        $page = self::pageNumber();
        if (request()->routeIs('search.index')) {
            return $page;
        }

        return request()->routeIs('blog.index', 'news.index') && $page > 1 ? $page : null;
    }

    private static function pageNumber(): ?int
    {
        $value = request()->query('page');

        if (! is_scalar($value)) {
            return null;
        }

        $page = filter_var($value, FILTER_VALIDATE_INT);

        return $page !== false && $page >= 1 ? $page : null;
    }
}
