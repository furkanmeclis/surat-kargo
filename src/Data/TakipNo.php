<?php

namespace FurkanMeclis\SuratKargo\Data;

class TakipNo
{

    /**
     * @var string $GonderenCariKodu
     */
    protected $GonderenCariKodu = null;

    /**
     * @var string $TakipNo
     */
    protected $TakipNo = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @param string $GonderenCariKodu
     * @param string $TakipNo
     * @param string $Sifre
     */
    public function __construct($GonderenCariKodu, $TakipNo, $Sifre)
    {
      $this->GonderenCariKodu = $GonderenCariKodu;
      $this->TakipNo = $TakipNo;
      $this->Sifre = $Sifre;
    }

    /**
     * @return string
     */
    public function getGonderenCariKodu()
    {
      return $this->GonderenCariKodu;
    }

    /**
     * @param string $GonderenCariKodu
     * @return \FurkanMeclis\SuratKargo\Data\TakipNo
     */
    public function setGonderenCariKodu($GonderenCariKodu)
    {
      $this->GonderenCariKodu = $GonderenCariKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getTakipNo()
    {
      return $this->TakipNo;
    }

    /**
     * @param string $TakipNo
     * @return \FurkanMeclis\SuratKargo\Data\TakipNo
     */
    public function setTakipNo($TakipNo)
    {
      $this->TakipNo = $TakipNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getSifre()
    {
      return $this->Sifre;
    }

    /**
     * @param string $Sifre
     * @return \FurkanMeclis\SuratKargo\Data\TakipNo
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

}
