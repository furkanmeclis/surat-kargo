<?php

namespace FurkanMeclis\SuratKargo\Data;

class PaketZimmet
{

    /**
     * @var string $PaketAdi
     */
    protected $PaketAdi = null;

    /**
     * @var int $Adedi
     */
    protected $Adedi = null;

    /**
     * @param int $Adedi
     */
    public function __construct($Adedi)
    {
      $this->Adedi = $Adedi;
    }

    /**
     * @return string
     */
    public function getPaketAdi()
    {
      return $this->PaketAdi;
    }

    /**
     * @param string $PaketAdi
     * @return \FurkanMeclis\SuratKargo\Data\PaketZimmet
     */
    public function setPaketAdi($PaketAdi)
    {
      $this->PaketAdi = $PaketAdi;
      return $this;
    }

    /**
     * @return int
     */
    public function getAdedi()
    {
      return $this->Adedi;
    }

    /**
     * @param int $Adedi
     * @return \FurkanMeclis\SuratKargo\Data\PaketZimmet
     */
    public function setAdedi($Adedi)
    {
      $this->Adedi = $Adedi;
      return $this;
    }

}
