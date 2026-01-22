<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfKFaturaTesellumEkHizmet implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var KFaturaTesellumEkHizmet[] $KFaturaTesellumEkHizmet
     */
    protected $KFaturaTesellumEkHizmet = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return KFaturaTesellumEkHizmet[]
     */
    public function getKFaturaTesellumEkHizmet()
    {
      return $this->KFaturaTesellumEkHizmet;
    }

    /**
     * @param KFaturaTesellumEkHizmet[] $KFaturaTesellumEkHizmet
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfKFaturaTesellumEkHizmet
     */
    public function setKFaturaTesellumEkHizmet(array $KFaturaTesellumEkHizmet = null)
    {
      $this->KFaturaTesellumEkHizmet = $KFaturaTesellumEkHizmet;
      return $this;
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset An offset to check for
     * @return boolean true on success or false on failure
     */
    public function offsetExists($offset)
    {
      return isset($this->KFaturaTesellumEkHizmet[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return KFaturaTesellumEkHizmet
     */
    public function offsetGet($offset)
    {
      return $this->KFaturaTesellumEkHizmet[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param KFaturaTesellumEkHizmet $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->KFaturaTesellumEkHizmet[] = $value;
      } else {
        $this->KFaturaTesellumEkHizmet[$offset] = $value;
      }
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to unset
     * @return void
     */
    public function offsetUnset($offset)
    {
      unset($this->KFaturaTesellumEkHizmet[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return KFaturaTesellumEkHizmet Return the current element
     */
    public function current()
    {
      return current($this->KFaturaTesellumEkHizmet);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->KFaturaTesellumEkHizmet);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->KFaturaTesellumEkHizmet);
    }

    /**
     * Iterator implementation
     *
     * @return boolean Return the validity of the current position
     */
    public function valid()
    {
      return $this->key() !== null;
    }

    /**
     * Iterator implementation
     * Rewind the Iterator to the first element
     *
     * @return void
     */
    public function rewind()
    {
      reset($this->KFaturaTesellumEkHizmet);
    }

    /**
     * Countable implementation
     *
     * @return KFaturaTesellumEkHizmet Return count of elements
     */
    public function count()
    {
      return count($this->KFaturaTesellumEkHizmet);
    }

}
