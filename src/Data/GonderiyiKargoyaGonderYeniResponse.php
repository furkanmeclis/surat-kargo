<?php

namespace FurkanMeclis\SuratKargo\Data;

class GonderiyiKargoyaGonderYeniResponse
{

    /**
     * @var string $GonderiyiKargoyaGonderYeniResult
     */
    protected $GonderiyiKargoyaGonderYeniResult = null;

    /**
     * @param string $GonderiyiKargoyaGonderYeniResult
     */
    public function __construct($GonderiyiKargoyaGonderYeniResult)
    {
      $this->GonderiyiKargoyaGonderYeniResult = $GonderiyiKargoyaGonderYeniResult;
    }

    /**
     * @return string
     */
    public function getGonderiyiKargoyaGonderYeniResult()
    {
      return $this->GonderiyiKargoyaGonderYeniResult;
    }

    /**
     * @param string $GonderiyiKargoyaGonderYeniResult
     * @return \FurkanMeclis\SuratKargo\Data\GonderiyiKargoyaGonderYeniResponse
     */
    public function setGonderiyiKargoyaGonderYeniResult($GonderiyiKargoyaGonderYeniResult)
    {
      $this->GonderiyiKargoyaGonderYeniResult = $GonderiyiKargoyaGonderYeniResult;
      return $this;
    }

}
