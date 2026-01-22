<?php

namespace FurkanMeclis\SuratKargo\Data;

class TeslimatiYapilanGuneGoreKargoBilgileriResponse
{

    /**
     * @var TeslimatiYapilanGuneGoreKargoBilgileriResult $TeslimatiYapilanGuneGoreKargoBilgileriResult
     */
    protected $TeslimatiYapilanGuneGoreKargoBilgileriResult = null;

    /**
     * @param TeslimatiYapilanGuneGoreKargoBilgileriResult $TeslimatiYapilanGuneGoreKargoBilgileriResult
     */
    public function __construct($TeslimatiYapilanGuneGoreKargoBilgileriResult)
    {
      $this->TeslimatiYapilanGuneGoreKargoBilgileriResult = $TeslimatiYapilanGuneGoreKargoBilgileriResult;
    }

    /**
     * @return TeslimatiYapilanGuneGoreKargoBilgileriResult
     */
    public function getTeslimatiYapilanGuneGoreKargoBilgileriResult()
    {
      return $this->TeslimatiYapilanGuneGoreKargoBilgileriResult;
    }

    /**
     * @param TeslimatiYapilanGuneGoreKargoBilgileriResult $TeslimatiYapilanGuneGoreKargoBilgileriResult
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatiYapilanGuneGoreKargoBilgileriResponse
     */
    public function setTeslimatiYapilanGuneGoreKargoBilgileriResult($TeslimatiYapilanGuneGoreKargoBilgileriResult)
    {
      $this->TeslimatiYapilanGuneGoreKargoBilgileriResult = $TeslimatiYapilanGuneGoreKargoBilgileriResult;
      return $this;
    }

}
