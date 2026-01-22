<?php

namespace FurkanMeclis\SuratKargo\Data;

class CargoTrackingMethod
{

    /**
     * @var string $CustomerCode
     */
    protected $CustomerCode = null;

    /**
     * @var string $Password
     */
    protected $Password = null;

    /**
     * @var string $SalesCode
     */
    protected $SalesCode = null;

    /**
     * @param string $CustomerCode
     * @param string $Password
     * @param string $SalesCode
     */
    public function __construct($CustomerCode, $Password, $SalesCode)
    {
      $this->CustomerCode = $CustomerCode;
      $this->Password = $Password;
      $this->SalesCode = $SalesCode;
    }

    /**
     * @return string
     */
    public function getCustomerCode()
    {
      return $this->CustomerCode;
    }

    /**
     * @param string $CustomerCode
     * @return \FurkanMeclis\SuratKargo\Data\CargoTrackingMethod
     */
    public function setCustomerCode($CustomerCode)
    {
      $this->CustomerCode = $CustomerCode;
      return $this;
    }

    /**
     * @return string
     */
    public function getPassword()
    {
      return $this->Password;
    }

    /**
     * @param string $Password
     * @return \FurkanMeclis\SuratKargo\Data\CargoTrackingMethod
     */
    public function setPassword($Password)
    {
      $this->Password = $Password;
      return $this;
    }

    /**
     * @return string
     */
    public function getSalesCode()
    {
      return $this->SalesCode;
    }

    /**
     * @param string $SalesCode
     * @return \FurkanMeclis\SuratKargo\Data\CargoTrackingMethod
     */
    public function setSalesCode($SalesCode)
    {
      $this->SalesCode = $SalesCode;
      return $this;
    }

}
