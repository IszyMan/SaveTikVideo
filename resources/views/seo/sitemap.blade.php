{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
@if ($type === 'style')
<xsl:stylesheet
    version="1.0"
    xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
    xmlns:sm="http://www.sitemaps.org/schemas/sitemap/0.9"
    exclude-result-prefixes="sm"
>
    <xsl:output method="html" encoding="UTF-8" indent="yes" />

    <xsl:template match="/">
        <xsl:variable name="isIndex" select="boolean(sm:sitemapindex)" />
        <xsl:variable name="rows" select="sm:sitemapindex/sm:sitemap | sm:urlset/sm:url" />

        <html lang="en">
            <head>
                <title>SaveTikVideo XML Sitemap</title>
                <meta name="viewport" content="width=device-width, initial-scale=1" />

                <style>
                    * {
                        box-sizing: border-box;
                    }

                    body {
                        margin: 0;
                        color: #263238;
                        background: #f5f7f9;
                        font: 14px/1.6 Arial, sans-serif;
                    }

                    .stv-header {
                        padding: 28px 20px;
                        color: #fff;
                        background: #163c48;
                    }

                    .stv-header p {
                        margin: 0;
                        color: #dce9ed;
                    }

                    .stv-container {
                        width: 100%;
                        max-width: 1100px;
                        margin: 0 auto;
                    }

                    h1 {
                        margin: 0 0 8px;
                        font-size: 28px;
                    }

                    main {
                        padding: 24px 20px 45px;
                    }

                    a {
                        color: #087e96;
                        text-decoration: none;
                    }

                    a:hover,
                    a:focus-visible {
                        text-decoration: underline;
                    }

                    .stv-back {
                        display: inline-block;
                        margin-bottom: 12px;
                    }

                    .stv-table-wrap {
                        overflow-x: auto;
                        background: #fff;
                        border: 1px solid #dce3e7;
                        border-radius: 6px;
                    }

                    table {
                        width: 100%;
                        border-collapse: collapse;
                        text-align: left;
                    }

                    th {
                        padding: 13px 16px;
                        color: #fff;
                        background: #244e5b;
                    }

                    td {
                        padding: 12px 16px;
                        border-bottom: 1px solid #e5eaed;
                        vertical-align: top;
                    }

                    tbody tr:nth-child(even) {
                        background: #f6f9fa;
                    }

                    tbody tr:hover {
                        background: #edf6f8;
                    }

                    tbody tr:last-child td {
                        border-bottom: 0;
                    }

                    .stv-url {
                        overflow-wrap: anywhere;
                    }

                    .stv-nowrap {
                        white-space: nowrap;
                    }

                    .stv-date {
                        width: 230px;
                    }

                    @@media (max-width: 600px) {
                        main {
                            padding: 20px 12px 35px;
                        }

                        h1 {
                            font-size: 24px;
                        }

                        th,
                        td {
                            padding: 10px;
                        }
                    }
                </style>
            </head>

            <body>
                <header class="stv-header">
                    <div class="stv-container">
                        <h1>
                            <xsl:choose>
                                <xsl:when test="$isIndex">XML Sitemap Index</xsl:when>
                                <xsl:otherwise>XML Sitemap</xsl:otherwise>
                            </xsl:choose>
                        </h1>

                        <p>SaveTikVideo — public pages and blog articles.</p>
                    </div>
                </header>

                <main class="stv-container">
                    <xsl:if test="not($isIndex)">
                        <a class="stv-back" href="{{ route('sitemap') }}">
                            Back to sitemap index
                        </a>
                    </xsl:if>

                    <p>
                        <xsl:choose>
                            <xsl:when test="$isIndex">
                                This table shows
                                <strong><xsl:value-of select="count($rows)" /></strong>
                                language sitemaps and
                                <strong>{{ count($downloaderLinks) }}</strong>
                                downloader pages.
                            </xsl:when>

                            <xsl:otherwise>
                                This sitemap contains
                                <strong><xsl:value-of select="count($rows)" /></strong>
                                URLs.
                            </xsl:otherwise>
                        </xsl:choose>
                    </p>

                    <div class="stv-table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col">URL</th>

                                    <xsl:if test="not($isIndex)">
                                        <th scope="col" class="stv-nowrap">Change Frequency</th>
                                        <th scope="col">Priority</th>
                                    </xsl:if>

                                    <th scope="col" class="stv-date stv-nowrap">Last Modified</th>
                                </tr>
                            </thead>

                            <tbody>
                                <xsl:if test="$isIndex">
                                    @foreach ($downloaderLinks as $downloader)
                                        <tr>
                                            <td class="stv-url">
                                                <a href="{{ $downloader['url'] }}">
                                                    {{ $downloader['url'] }}
                                                </a>
                                            </td>

                                            <td class="stv-date stv-nowrap">
                                                {{ str_replace('T', ' ', $downloader['lastmod']) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </xsl:if>
                                <xsl:for-each select="$rows">
                                    <tr>
                                        <td class="stv-url">
                                            <a href="{sm:loc}">
                                                <xsl:value-of select="sm:loc" />
                                            </a>
                                        </td>

                                        <xsl:if test="not($isIndex)">
                                            <td class="stv-nowrap">
                                                <xsl:value-of select="sm:changefreq" />
                                            </td>

                                            <td class="stv-nowrap">
                                                <xsl:value-of select="sm:priority" />
                                            </td>
                                        </xsl:if>

                                        <td class="stv-date stv-nowrap">
                                            <xsl:value-of select="translate(sm:lastmod, 'T', ' ')" />
                                        </td>
                                    </tr>
                                </xsl:for-each>

                                
                            </tbody>
                        </table>
                    </div>
                </main>
            </body>
        </html>
    </xsl:template>
</xsl:stylesheet>
@else
{!! '<?xml-stylesheet type="text/xsl" href="' . htmlspecialchars(route('sitemap.style'), ENT_QUOTES | ENT_XML1, 'UTF-8') . '"?>' !!}
@if ($type === 'index')
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach ($items as $item)
        <sitemap>
            <loc>{!! htmlspecialchars($item['url'], ENT_QUOTES | ENT_XML1, 'UTF-8') !!}</loc>
            @if (!empty($item['lastmod']))
                <lastmod>{{ $item['lastmod'] }}</lastmod>
            @endif
        </sitemap>
    @endforeach
</sitemapindex>
@else
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach ($items as $item)
        <url>
            <loc>{!! htmlspecialchars($item['url'], ENT_QUOTES | ENT_XML1, 'UTF-8') !!}</loc>
            @if (!empty($item['lastmod']))
                <lastmod>{{ $item['lastmod'] }}</lastmod>
            @endif
            <changefreq>{{ $item['changefreq'] }}</changefreq>
            <priority>{{ $item['priority'] }}</priority>
        </url>
    @endforeach
</urlset>
@endif
@endif