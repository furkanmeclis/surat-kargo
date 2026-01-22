<?php

namespace FurkanMeclis\SuratKargo\Data;

class GonderiSilResponse
{

    /**
     * @var string $GonderiSilResult
     */
    protected $GonderiSilResult = null;

    /**
     * @param string $GonderiSilResult
     */
    public function __construct($GonderiSilResult)
    {
      $this->GonderiSilResult = $GonderiSilResult;
    }

    /**
     * @return string
     */
    public function getGonderiSilResult()
    {
      return $this->GonderiSilResult;
    }

    /**
     * @param string $GonderiSilResult
     * @return \FurkanMeclis\SuratKargo\Data\GonderiSilResponse
     */
    public function setGonderiSilResult($GonderiSilResult)
    {
      $this->GonderiSilResult = $GonderiSilResult;
      return $this;
    }

}
