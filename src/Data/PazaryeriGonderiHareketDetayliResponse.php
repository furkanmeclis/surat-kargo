<?php

namespace FurkanMeclis\SuratKargo\Data;

class PazaryeriGonderiHareketDetayliResponse
{

    /**
     * @var string $PazaryeriGonderiHareketDetayliResult
     */
    protected $PazaryeriGonderiHareketDetayliResult = null;

    /**
     * @param string $PazaryeriGonderiHareketDetayliResult
     */
    public function __construct($PazaryeriGonderiHareketDetayliResult)
    {
      $this->PazaryeriGonderiHareketDetayliResult = $PazaryeriGonderiHareketDetayliResult;
    }

    /**
     * @return string
     */
    public function getPazaryeriGonderiHareketDetayliResult()
    {
      return $this->PazaryeriGonderiHareketDetayliResult;
    }

    /**
     * @param string $PazaryeriGonderiHareketDetayliResult
     * @return \FurkanMeclis\SuratKargo\Data\PazaryeriGonderiHareketDetayliResponse
     */
    public function setPazaryeriGonderiHareketDetayliResult($PazaryeriGonderiHareketDetayliResult)
    {
      $this->PazaryeriGonderiHareketDetayliResult = $PazaryeriGonderiHareketDetayliResult;
      return $this;
    }

}
