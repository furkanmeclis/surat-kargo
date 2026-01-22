<?php

namespace FurkanMeclis\SuratKargo\Data;

class GonderiyiKargoyaGonderResponse
{

    /**
     * @var string $GonderiyiKargoyaGonderResult
     */
    protected $GonderiyiKargoyaGonderResult = null;

    /**
     * @param string $GonderiyiKargoyaGonderResult
     */
    public function __construct($GonderiyiKargoyaGonderResult)
    {
      $this->GonderiyiKargoyaGonderResult = $GonderiyiKargoyaGonderResult;
    }

    /**
     * @return string
     */
    public function getGonderiyiKargoyaGonderResult()
    {
      return $this->GonderiyiKargoyaGonderResult;
    }

    /**
     * @param string $GonderiyiKargoyaGonderResult
     * @return \FurkanMeclis\SuratKargo\Data\GonderiyiKargoyaGonderResponse
     */
    public function setGonderiyiKargoyaGonderResult($GonderiyiKargoyaGonderResult)
    {
      $this->GonderiyiKargoyaGonderResult = $GonderiyiKargoyaGonderResult;
      return $this;
    }

}
