<?php

namespace Supay;

use Supay\System\SystemClient;
use Supay\Branches\BranchesClient;
use Supay\Pos\PosClient;
use Supay\Siat\SiatClient;
use Supay\Catalogs\CatalogsClient;
use Supay\Invoices\InvoicesClient;
use Psr\Http\Client\ClientInterface;
use Supay\Core\Client\RawClient;
use Exception;

class Supay
{
    /**
     * @var SystemClient $system
     */
    public SystemClient $system;

    /**
     * @var BranchesClient $branches
     */
    public BranchesClient $branches;

    /**
     * @var PosClient $pos
     */
    public PosClient $pos;

    /**
     * @var SiatClient $siat
     */
    public SiatClient $siat;

    /**
     * @var CatalogsClient $catalogs
     */
    public CatalogsClient $catalogs;

    /**
     * @var InvoicesClient $invoices
     */
    public InvoicesClient $invoices;

    /**
     * @var array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options @phpstan-ignore-next-line Property is used in endpoint methods via HttpEndpointGenerator
     */
    private array $options;

    /**
     * @var RawClient $client
     */
    private RawClient $client;

    /**
     * @param ?string $apiKey The apiKey to use for authentication.
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     */
    public function __construct(
        ?string $apiKey = null,
        ?array $options = null,
    ) {
        $apiKey ??= $this->getFromEnvOrThrow('SUPAY_API_KEY', 'Please pass in apiKey or set the environment variable SUPAY_API_KEY.');
        $defaultHeaders = [
            'X-API-Key' => $apiKey,
            'X-Fern-Language' => 'PHP',
            'X-Fern-SDK-Name' => 'Supay',
            'X-Fern-SDK-Version' => '0.1.0',
            'User-Agent' => 'supay/supay/0.1.0',
        ];

        $this->options = $options ?? [];

        $this->options['headers'] = array_merge(
            $defaultHeaders,
            $this->options['headers'] ?? [],
        );

        $this->client = new RawClient(
            options: $this->options,
        );

        $this->system = new SystemClient($this->client, $this->options);
        $this->branches = new BranchesClient($this->client, $this->options);
        $this->pos = new PosClient($this->client, $this->options);
        $this->siat = new SiatClient($this->client, $this->options);
        $this->catalogs = new CatalogsClient($this->client, $this->options);
        $this->invoices = new InvoicesClient($this->client, $this->options);
    }

    /**
     * @param string $env
     * @param string $message
     * @return string
     */
    private function getFromEnvOrThrow(string $env, string $message): string
    {
        $value = getenv($env);
        return $value ? (string) $value : throw new Exception($message);
    }
}
