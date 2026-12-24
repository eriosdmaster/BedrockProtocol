<?php

/*
 * This file is part of BedrockProtocol.
 * Copyright (C) 2014-2022 PocketMine Team <https://github.com/pmmp/BedrockProtocol>
 *
 * BedrockProtocol is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol;

use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStackWrapper;
use function array_values;
use function count;
use function method_exists;
use function strlen;

/**
 * Opens a script-owned virtual container without a backing block or entity.
 *
 * Bedrock 1.26.70 protocol 2259.
 */
final class VirtualContainerOpenPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::VIRTUAL_CONTAINER_OPEN_PACKET;

	private int $containerId;
	private int $sessionId;
	private string $title;
	/** @var ItemStackWrapper[] */
	private array $slots;

	/**
	 * @generate-create-func
	 * @param ItemStackWrapper[] $slots
	 */
	public static function create(int $containerId, int $sessionId, string $title, array $slots) : self{
		if($containerId < 0 || $containerId > 255){
			throw new \InvalidArgumentException("Container ID must fit uint8");
		}
		if($sessionId < 1){
			throw new \InvalidArgumentException("Virtual container session ID must be positive");
		}
		if(strlen($title) > 256){
			throw new \InvalidArgumentException("Virtual container title exceeds 256 bytes");
		}
		if(count($slots) < 1 || count($slots) > 54){
			throw new \InvalidArgumentException("Virtual containers must contain 1-54 slots");
		}
		foreach($slots as $slot){
			if(!$slot instanceof ItemStackWrapper){
				throw new \InvalidArgumentException("Virtual container slots must be ItemStackWrapper instances");
			}
		}
		$result = new self;
		$result->containerId = $containerId;
		$result->sessionId = $sessionId;
		$result->title = $title;
		$result->slots = array_values($slots);
		return $result;
	}

	public function getContainerId() : int{ return $this->containerId; }
	public function getSessionId() : int{ return $this->sessionId; }
	public function getTitle() : string{ return $this->title; }
	/** @return ItemStackWrapper[] */
	public function getSlots() : array{ return $this->slots; }

	protected function decodePayload(ByteBufferReader $in) : void{
		$this->containerId = Byte::readUnsigned($in);
		$this->sessionId = CommonTypes::getActorRuntimeId($in);
		$this->title = CommonTypes::getString($in);
		$count = VarInt::readUnsignedInt($in);
		if($this->sessionId < 1 || strlen($this->title) > 256 || $count < 1 || $count > 54){
			throw new PacketDecodeException("Invalid virtual container open packet");
		}
		$this->slots = [];
		for($i = 0; $i < $count; ++$i){
			$this->slots[] = CommonTypes::getNetworkItemStackDescriptor($in);
		}
	}

	protected function encodePayload(ByteBufferWriter $out) : void{
		Byte::writeUnsigned($out, $this->containerId);
		CommonTypes::putActorRuntimeId($out, $this->sessionId);
		CommonTypes::putString($out, $this->title);
		VarInt::writeUnsignedInt($out, count($this->slots));
		foreach($this->slots as $slot){
			CommonTypes::putNetworkItemStackDescriptor($out, $slot);
		}
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return method_exists($handler, "handleVirtualContainerOpen")
			? $handler->handleVirtualContainerOpen($this)
			: true;
	}
}
