<?php

namespace FurkanMeclis\SuratKargo\Data;

class PaletStatuResponse
{

    /**
     * @var PaletOkutmaResponse $PaletStatuResult
     */
    protected $PaletStatuResult = null;

    /**
     * @param PaletOkutmaResponse $PaletStatuResult
     */
    public function __construct($PaletStatuResult)
    {
      $this->PaletStatuResult = $PaletStatuResult;
    }

    /**
     * @return PaletOkutmaResponse
     */
    public function getPaletStatuResult()
    {
      return $this->PaletStatuResult;
    }

    /**
     * @param PaletOkutmaResponse $PaletStatuResult
     * @return \FurkanMeclis\SuratKargo\Data\PaletStatuResponse
     */
    public function setPaletStatuResult($PaletStatuResult)
    {
      $this->PaletStatuResult = $PaletStatuResult;
      return $this;
    }

}
