<?php

namespace FurkanMeclis\SuratKargo\Data;

class PaletOkutmaResponse
{

    /**
     * @var boolean $IsError
     */
    protected $IsError = null;

    /**
     * @var string $Message
     */
    protected $Message = null;

    /**
     * @var ArrayOfSiparisBilgisi $Siparisler
     */
    protected $Siparisler = null;

    /**
     * @param boolean $IsError
     */
    public function __construct($IsError)
    {
      $this->IsError = $IsError;
    }

    /**
     * @return boolean
     */
    public function getIsError()
    {
      return $this->IsError;
    }

    /**
     * @param boolean $IsError
     * @return \FurkanMeclis\SuratKargo\Data\PaletOkutmaResponse
     */
    public function setIsError($IsError)
    {
      $this->IsError = $IsError;
      return $this;
    }

    /**
     * @return string
     */
    public function getMessage()
    {
      return $this->Message;
    }

    /**
     * @param string $Message
     * @return \FurkanMeclis\SuratKargo\Data\PaletOkutmaResponse
     */
    public function setMessage($Message)
    {
      $this->Message = $Message;
      return $this;
    }

    /**
     * @return ArrayOfSiparisBilgisi
     */
    public function getSiparisler()
    {
      return $this->Siparisler;
    }

    /**
     * @param ArrayOfSiparisBilgisi $Siparisler
     * @return \FurkanMeclis\SuratKargo\Data\PaletOkutmaResponse
     */
    public function setSiparisler($Siparisler)
    {
      $this->Siparisler = $Siparisler;
      return $this;
    }

}
