<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use RuntimeException;

class LogController extends Controller
{
    private const MAX_LOG_BYTES = 2097152;

    private const ENTRIES_PER_PAGE = 50;

    public function index(Request $request): View
    {
        $logFiles = $this->logFiles();
        $fileName = $request->query('file') ?? ($logFiles[0]['name'] ?? null);
        $selectedFile = collect($logFiles)->firstWhere('name', $fileName);

        abort_if($fileName !== null && $selectedFile === null, 404);

        $allEntries = $selectedFile === null ? [] : $this->readEntries($selectedFile['path']);
        $page = filter_var($request->query('page', 1), FILTER_VALIDATE_INT);
        $page = $page === false ? 0 : $page;
        $pageCount = max(1, (int) ceil(\count($allEntries) / self::ENTRIES_PER_PAGE));

        abort_if($page < 1 || $page > $pageCount, 404);

        return view('admin.logs', [
            'logFiles' => $logFiles,
            'selectedFile' => $selectedFile,
            'entries' => \array_slice($allEntries, ($page - 1) * self::ENTRIES_PER_PAGE, self::ENTRIES_PER_PAGE),
            'entryCount' => \count($allEntries),
            'entryPage' => $page,
            'pageCount' => $pageCount,
            'previousPageUrl' => $page > 1
                ? route('admin.logs', ['file' => $fileName, 'page' => $page - 1])
                : null,
            'nextPageUrl' => $page < $pageCount
                ? route('admin.logs', ['file' => $fileName, 'page' => $page + 1])
                : null,
        ]);
    }

    /**
     * @return list<array{name: string, path: string, size: int, modified: int}>
     */
    private function logFiles(): array
    {
        $directory = realpath(storage_path('logs'));

        if ($directory === false || ! is_dir($directory)) {
            return [];
        }

        $files = [];

        foreach (File::files($directory) as $file) {
            $name = $file->getFilename();
            $path = realpath($file->getPathname());

            if (
                strtolower($file->getExtension()) !== 'log'
                || $file->isLink()
                || $path === false
                || dirname($path) !== $directory
            ) {
                continue;
            }

            $files[] = [
                'name' => $name,
                'path' => $path,
                'size' => $file->getSize(),
                'modified' => $file->getMTime(),
            ];
        }

        usort($files, fn (array $first, array $second): int => $second['modified'] <=> $first['modified']);

        return $files;
    }

    /**
     * @return list<array{timestamp: string, channel: string, level: string, message: string}>
     */
    private function readEntries(string $path): array
    {
        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new RuntimeException('The selected application log could not be opened.');
        }

        try {
            $size = filesize($path);

            if ($size === false) {
                throw new RuntimeException('The selected application log size could not be read.');
            }

            $offset = max(0, $size - self::MAX_LOG_BYTES);

            if ($offset > 0) {
                if (fseek($handle, $offset) !== 0) {
                    throw new RuntimeException('The selected application log could not be positioned for reading.');
                }

                fgets($handle);
            }

            $entries = [];
            $currentEntry = null;

            while (($line = fgets($handle, 65536)) !== false) {
                $line = rtrim($line, "\r\n");

                if (preg_match('/^\[(?<timestamp>[^\]]+)\]\s+(?<channel>[\w.-]+)\.(?<level>[A-Z]+):\s?(?<message>.*)$/', $line, $matches)) {
                    if ($currentEntry !== null) {
                        $entries[] = $currentEntry;
                    }

                    $currentEntry = [
                        'timestamp' => $matches['timestamp'],
                        'channel' => $matches['channel'],
                        'level' => $matches['level'],
                        'message' => $matches['message'],
                    ];

                    continue;
                }

                if ($currentEntry === null) {
                    if ($line !== '') {
                        $entries[] = [
                            'timestamp' => '—',
                            'channel' => 'application',
                            'level' => 'LOG',
                            'message' => substr($line, 0, 16384),
                        ];
                    }

                    continue;
                }

                if (\strlen($currentEntry['message']) < 16384) {
                    $currentEntry['message'] .= "\n".substr($line, 0, 16384 - \strlen($currentEntry['message']));
                }
            }

            if ($currentEntry !== null) {
                $entries[] = $currentEntry;
            }

            return array_reverse($entries);
        } finally {
            fclose($handle);
        }
    }
}
