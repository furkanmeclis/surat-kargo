<?php

namespace FurkanMeclis\SuratKargo\Data;

class TakipNodanKargoTeslimatBilgisiResponse
{

    /**
     * @var TeslimatBilgisiSonuc $TakipNodanKargoTeslimatBilgisiResult
     */
    protected $TakipNodanKargoTeslimatBilgisiResult = null;

    /**
     * @param TeslimatBilgisiSonuc $TakipNodanKargoTeslimatBilgisiResult
     */
    public function __construct($TakipNodanKargoTeslimatBilgisiResult)
    {
      $this->TakipNodanKargoTeslimatBilgisiResult = $TakipNodanKargoTeslimatBilgisiResult;
    }

    /**
     * @return TeslimatBilgisiSonuc
     */
    public function getTakipNodanKargoTeslimatBilgisiResult()
    {
      return $this->TakipNodanKargoTeslimatBilgisiResult;
    }

    /**
     * @param TeslimatBilgisiSonuc $TakipNodanKargoTeslimatBilgisiResult
     * @return \FurkanMeclis\SuratKargo\Data\TakipNodanKargoTeslimatBilgisiResponse
     */
    public function setTakipNodanKargoTeslimatBilgisiResult($TakipNodanKargoTeslimatBilgisiResult)
    {
      $this->TakipNodanKargoTeslimatBilgisiResult = $TakipNodanKargoTeslimatBilgisiResult;
      return $this;
    }

}
