<?php

namespace FurkanMeclis\SuratKargo\Data;

class GonderilenKargoDetayiResponse
{

    /**
     * @var string $GonderilenKargoDetayiResult
     */
    protected $GonderilenKargoDetayiResult = null;

    /**
     * @param string $GonderilenKargoDetayiResult
     */
    public function __construct($GonderilenKargoDetayiResult)
    {
      $this->GonderilenKargoDetayiResult = $GonderilenKargoDetayiResult;
    }

    /**
     * @return string
     */
    public function getGonderilenKargoDetayiResult()
    {
      return $this->GonderilenKargoDetayiResult;
    }

    /**
     * @param string $GonderilenKargoDetayiResult
     * @return \FurkanMeclis\SuratKargo\Data\GonderilenKargoDetayiResponse
     */
    public function setGonderilenKargoDetayiResult($GonderilenKargoDetayiResult)
    {
      $this->GonderilenKargoDetayiResult = $GonderilenKargoDetayiResult;
      return $this;
    }

}
