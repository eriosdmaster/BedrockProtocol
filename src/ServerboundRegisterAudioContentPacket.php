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
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\types\AudioContentRegistrationEntry;
use function call_user_func;
use function count;
use function method_exists;

final class ServerboundRegisterAudioContentPacket extends DataPacket implements ServerboundPacket{
	public const NETWORK_ID = ProtocolInfo::SERVERBOUND_REGISTER_AUDIO_CONTENT_PACKET;
	/** @var AudioContentRegistrationEntry[] */
	public array $registrations = [];

	/** @param AudioContentRegistrationEntry[] $registrations */
	public static function create(array $registrations) : self{
		if(count($registrations) > 64){
			throw new \InvalidArgumentException("At most 64 audio content registrations are allowed");
		}
		$result = new self;
		$result->registrations = $registrations;
		return $result;
	}

	protected function decodePayload(ByteBufferReader $in) : void{
		$count = VarInt::readUnsignedInt($in);
		if($count > 64){
			throw new PacketDecodeException("Too many audio content registrations: $count");
		}
		$this->registrations = [];
		for($i = 0; $i < $count; ++$i){
			$this->registrations[] = AudioContentRegistrationEntry::read($in);
		}
	}

	protected function encodePayload(ByteBufferWriter $out) : void{
		VarInt::writeUnsignedInt($out, count($this->registrations));
		foreach($this->registrations as $registration){
			$registration->write($out);
		}
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return method_exists($handler, "handleServerboundRegisterAudioContent") ? (bool) call_user_func([$handler, "handleServerboundRegisterAudioContent"], $this) : false;
	}
}
