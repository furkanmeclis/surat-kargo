<?php

namespace FurkanMeclis\SuratKargo\Data;

class BirimBazliKargoDetayiResponse
{

    /**
     * @var BirimBazliKargoDetayiResponse $KargoDetayResponse
     */
    protected $KargoDetayResponse = null;

    /**
     * @param BirimBazliKargoDetayiResponse $KargoDetayResponse
     */
    public function __construct($KargoDetayResponse)
    {
      $this->KargoDetayResponse = $KargoDetayResponse;
    }

    /**
     * @return BirimBazliKargoDetayiResponse
     */
    public function getKargoDetayResponse()
    {
      return $this->KargoDetayResponse;
    }

    /**
     * @param BirimBazliKargoDetayiResponse $KargoDetayResponse
     * @return \FurkanMeclis\SuratKargo\Data\BirimBazliKargoDetayiResponse
     */
    public function setKargoDetayResponse($KargoDetayResponse)
    {
      $this->KargoDetayResponse = $KargoDetayResponse;
      return $this;
    }

}
