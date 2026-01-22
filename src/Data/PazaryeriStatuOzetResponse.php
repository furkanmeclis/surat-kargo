<?php

namespace FurkanMeclis\SuratKargo\Data;

class PazaryeriStatuOzetResponse
{

    /**
     * @var string $PazaryeriStatuOzetResult
     */
    protected $PazaryeriStatuOzetResult = null;

    /**
     * @param string $PazaryeriStatuOzetResult
     */
    public function __construct($PazaryeriStatuOzetResult)
    {
      $this->PazaryeriStatuOzetResult = $PazaryeriStatuOzetResult;
    }

    /**
     * @return string
     */
    public function getPazaryeriStatuOzetResult()
    {
      return $this->PazaryeriStatuOzetResult;
    }

    /**
     * @param string $PazaryeriStatuOzetResult
     * @return \FurkanMeclis\SuratKargo\Data\PazaryeriStatuOzetResponse
     */
    public function setPazaryeriStatuOzetResult($PazaryeriStatuOzetResult)
    {
      $this->PazaryeriStatuOzetResult = $PazaryeriStatuOzetResult;
      return $this;
    }

}
