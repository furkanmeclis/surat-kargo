<?php

namespace FurkanMeclis\SuratKargo\Data;

class MusteriBilgisiResponse
{

    /**
     * @var string $MusteriBilgisiResult
     */
    protected $MusteriBilgisiResult = null;

    /**
     * @param string $MusteriBilgisiResult
     */
    public function __construct($MusteriBilgisiResult)
    {
      $this->MusteriBilgisiResult = $MusteriBilgisiResult;
    }

    /**
     * @return string
     */
    public function getMusteriBilgisiResult()
    {
      return $this->MusteriBilgisiResult;
    }

    /**
     * @param string $MusteriBilgisiResult
     * @return \FurkanMeclis\SuratKargo\Data\MusteriBilgisiResponse
     */
    public function setMusteriBilgisiResult($MusteriBilgisiResult)
    {
      $this->MusteriBilgisiResult = $MusteriBilgisiResult;
      return $this;
    }

}
