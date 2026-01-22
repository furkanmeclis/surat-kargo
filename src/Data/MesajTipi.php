<?php

namespace FurkanMeclis\SuratKargo\Data;

class MesajTipi
{

    /**
     * @var boolean $isError
     */
    protected $isError = null;

    /**
     * @var string $Message
     */
    protected $Message = null;

    /**
     * @var anyType $Barcode
     */
    protected $Barcode = null;

    /**
     * @param boolean $isError
     */
    public function __construct($isError)
    {
      $this->isError = $isError;
    }

    /**
     * @return boolean
     */
    public function getIsError()
    {
      return $this->isError;
    }

    /**
     * @param boolean $isError
     * @return \FurkanMeclis\SuratKargo\Data\MesajTipi
     */
    public function setIsError($isError)
    {
      $this->isError = $isError;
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
     * @return \FurkanMeclis\SuratKargo\Data\MesajTipi
     */
    public function setMessage($Message)
    {
      $this->Message = $Message;
      return $this;
    }

    /**
     * @return anyType
     */
    public function getBarcode()
    {
      return $this->Barcode;
    }

    /**
     * @param anyType $Barcode
     * @return \FurkanMeclis\SuratKargo\Data\MesajTipi
     */
    public function setBarcode($Barcode)
    {
      $this->Barcode = $Barcode;
      return $this;
    }

}
