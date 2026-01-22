<?php

namespace FurkanMeclis\SuratKargo\Data;

class ATDisiMahalleListesi
{

    /**
     * @var string $GonderenCariKodu
     */
    protected $GonderenCariKodu = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @var string $MahalleId
     */
    protected $MahalleId = null;

    /**
     * @param string $GonderenCariKodu
     * @param string $Sifre
     * @param string $MahalleId
     */
    public function __construct($GonderenCariKodu, $Sifre, $MahalleId)
    {
      $this->GonderenCariKodu = $GonderenCariKodu;
      $this->Sifre = $Sifre;
      $this->MahalleId = $MahalleId;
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
     * @return \FurkanMeclis\SuratKargo\Data\ATDisiMahalleListesi
     */
    public function setGonderenCariKodu($GonderenCariKodu)
    {
      $this->GonderenCariKodu = $GonderenCariKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\ATDisiMahalleListesi
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

    /**
     * @return string
     */
    public function getMahalleId()
    {
      return $this->MahalleId;
    }

    /**
     * @param string $MahalleId
     * @return \FurkanMeclis\SuratKargo\Data\ATDisiMahalleListesi
     */
    public function setMahalleId($MahalleId)
    {
      $this->MahalleId = $MahalleId;
      return $this;
    }

}
