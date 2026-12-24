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

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\PassengerOfBlockArguments;

final class SetPassengerOfBlockPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::SET_PASSENGER_OF_BLOCK_PACKET;
	public int $passenger;
	public ?PassengerOfBlockArguments $passengerBlockData = null;

	public static function create(int $passenger, ?PassengerOfBlockArguments $passengerBlockData = null) : self{
		$result = new self;
		$result->passenger = $passenger;
		$result->passengerBlockData = $passengerBlockData;
		return $result;
	}

	protected function decodePayload(ByteBufferReader $in) : void{
		$this->passenger = CommonTypes::getActorUniqueId($in);
		$this->passengerBlockData = CommonTypes::readOptional($in, PassengerOfBlockArguments::read(...));
	}

	protected function encodePayload(ByteBufferWriter $out) : void{
		CommonTypes::putActorUniqueId($out, $this->passenger);
		CommonTypes::writeOptional($out, $this->passengerBlockData, fn(ByteBufferWriter $out, PassengerOfBlockArguments $data) => $data->write($out));
	}

	public function handle(PacketHandlerInterface $handler) : bool{ return false; }
}
