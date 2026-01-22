<?php

namespace FurkanMeclis\SuratKargo\Data;

class PaletOlusturResponse
{

    /**
     * @var PaletOlusturResponse $PaletOlusturResult
     */
    protected $PaletOlusturResult = null;

    /**
     * @param PaletOlusturResponse $PaletOlusturResult
     */
    public function __construct($PaletOlusturResult)
    {
      $this->PaletOlusturResult = $PaletOlusturResult;
    }

    /**
     * @return PaletOlusturResponse
     */
    public function getPaletOlusturResult()
    {
      return $this->PaletOlusturResult;
    }

    /**
     * @param PaletOlusturResponse $PaletOlusturResult
     * @return \FurkanMeclis\SuratKargo\Data\PaletOlusturResponse
     */
    public function setPaletOlusturResult($PaletOlusturResult)
    {
      $this->PaletOlusturResult = $PaletOlusturResult;
      return $this;
    }

}
