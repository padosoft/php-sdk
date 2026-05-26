<?php

namespace Oneall\Test\Api;

use Oneall\Api\Pagination;

class TestingApi extends \PHPUnit\Framework\TestCase
{
    /**
     * @var \Oneall\Client\ClientInterface|\PHPUnit\Framework\MockObject\MockObject
     */
    protected $client;

    /**
     * Our testing timeout
     *
     * @var int
     */
    protected $timeout = 60;

    /**
     * Our testing options
     *
     * @var array
     */
    protected $options;

    /**
     * Our testing response
     *
     * @var \StdClass
     */
    protected $response;

    /**
     * Our testing response
     *
     * @var \Oneall\Api\Pagination|\PHPUnit\Framework\MockObject\MockObject
     */
    protected $pagination;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->client   = $this->createMock('Oneall\Client\ClientInterface');
        $this->options  = ['my' => 'option'];
        $this->response = $this->createMock('Oneall\Client\Response');

        $this->pagination = $this->getMockBuilder('Oneall\Api\Pagination')
            ->disableOriginalConstructor()
            ->onlyMethods(['build'])
            ->getMock();
        $this->pagination->method('build')->willReturn('?page=10&entries_per_page=10&order_direction=desc');
    }

    /**
     * @return string
     */
    protected function getDefaultPaginationQuery()
    {
        $pagination = new Pagination();

        return $pagination->build();
    }

    /**
     * @param int    $page
     * @param int    $amount
     * @param string $order
     *
     * @return string
     */
    protected function getCustomPaginationBuild($page, $amount, $order)
    {
        $pagination = new Pagination($page, $amount, $order);

        return $pagination->build();
    }
}
