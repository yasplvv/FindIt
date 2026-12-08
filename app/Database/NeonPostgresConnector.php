<?php

namespace App\Database;

use Illuminate\Database\Connectors\PostgresConnector;

class NeonPostgresConnector extends PostgresConnector
{
    /**
     * Append Neon endpoint ID option to the PostgreSQL DSN when configured
     * or when connecting to a Neon host on environments lacking SNI support.
     */
    protected function getDsn(array $config)
    {
        $dsn = parent::getDsn($config);

        $endpointId = $config['endpoint_id'] ?? null;
        if (! $endpointId && isset($config['host']) && str_ends_with($config['host'], '.neon.tech')) {
            $firstSegment = explode('.', $config['host'])[0] ?? '';
            if (str_starts_with($firstSegment, 'ep-')) {
                $endpointId = preg_replace('/-pooler$/', '', $firstSegment);
            }
        }

        if ($endpointId) {
            $escaped = str_replace(['\\', "'"], ['\\\\', "\\'"], (string) $endpointId);
            $dsn .= ";options='endpoint={$escaped}'";
        }

        return $dsn;
    }
}
