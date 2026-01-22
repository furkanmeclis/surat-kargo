<?php

namespace FurkanMeclis\SuratKargo\Data;

class IadeKargolarTopluAlim
{

    /**
     * @var ArrayOfString $GondericiCariKodlari
     */
    protected $GondericiCariKodlari = null;

    /**
     * @var string $WebPassword
     */
    protected $WebPassword = null;

    /**
     * @var string $BasTar
     */
    protected $BasTar = null;

    /**
     * @var string $BitTar
     */
    protected $BitTar = null;

    /**
     * @param ArrayOfString $GondericiCariKodlari
     * @param string $WebPassword
     * @param string $BasTar
     * @param string $BitTar
     */
    public function __construct($GondericiCariKodlari, $WebPassword, $BasTar, $BitTar)
    {
      $this->GondericiCariKodlari = $GondericiCariKodlari;
      $this->WebPassword = $WebPassword;
      $this->BasTar = $BasTar;
      $this->BitTar = $BitTar;
    }

    /**
     * @return ArrayOfString
     */
    public function getGondericiCariKodlari()
    {
      return $this->GondericiCariKodlari;
    }

    /**
     * @param ArrayOfString $GondericiCariKodlari
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolarTopluAlim
     */
    public function setGondericiCariKodlari($GondericiCariKodlari)
    {
      $this->GondericiCariKodlari = $GondericiCariKodlari;
      return $this;
    }

    /**
     * @return string
     */
    public function getWebPassword()
    {
      return $this->WebPassword;
    }

    /**
     * @param string $WebPassword
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolarTopluAlim
     */
    public function setWebPassword($WebPassword)
    {
      $this->WebPassword = $WebPassword;
      return $this;
    }

    /**
     * @return string
     */
    public function getBasTar()
    {
      return $this->BasTar;
    }

    /**
     * @param string $BasTar
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolarTopluAlim
     */
    public function setBasTar($BasTar)
    {
      $this->BasTar = $BasTar;
      return $this;
    }

    /**
     * @return string
     */
    public function getBitTar()
    {
      return $this->BitTar;
    }

    /**
     * @param string $BitTar
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolarTopluAlim
     */
    public function setBitTar($BitTar)
    {
      $this->BitTar = $BitTar;
      return $this;
    }

}
