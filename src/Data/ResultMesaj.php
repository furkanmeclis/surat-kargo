<?php

namespace FurkanMeclis\SuratKargo\Data;

class ResultMesaj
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
     * @var string $KargoTakipNo
     */
    protected $KargoTakipNo = null;

    /**
     * @var ArrayOfAnyType $Barcode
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
     * @return \FurkanMeclis\SuratKargo\Data\ResultMesaj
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
     * @return \FurkanMeclis\SuratKargo\Data\ResultMesaj
     */
    public function setMessage($Message)
    {
      $this->Message = $Message;
      return $this;
    }

    /**
     * @return string
     */
    public function getKargoTakipNo()
    {
      return $this->KargoTakipNo;
    }

    /**
     * @param string $KargoTakipNo
     * @return \FurkanMeclis\SuratKargo\Data\ResultMesaj
     */
    public function setKargoTakipNo($KargoTakipNo)
    {
      $this->KargoTakipNo = $KargoTakipNo;
      return $this;
    }

    /**
     * @return ArrayOfAnyType
     */
    public function getBarcode()
    {
      return $this->Barcode;
    }

    /**
     * @param ArrayOfAnyType $Barcode
     * @return \FurkanMeclis\SuratKargo\Data\ResultMesaj
     */
    public function setBarcode($Barcode)
    {
      $this->Barcode = $Barcode;
      return $this;
    }

}
