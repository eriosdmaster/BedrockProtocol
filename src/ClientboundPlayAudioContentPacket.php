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

final class ClientboundPlayAudioContentPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_PLAY_AUDIO_CONTENT_PACKET;

	public const PLAYBACK_TYPE_MUSIC = "Music";
	public const PLAYBACK_TYPE_SOUND = "Sound";
	public const PLAYBACK_TYPE_CONCURRENT_MUSIC = "ConcurrentMusic";

	public string $sharedMetadata;
	public string $playbackContent;
	public string $playbackType;
	public PlaySoundPacket $playSound;

	public static function create(string $sharedMetadata, string $playbackContent, string $playbackType, PlaySoundPacket $playSound) : self{
		$result = new self;
		$result->sharedMetadata = $sharedMetadata;
		$result->playbackContent = $playbackContent;
		$result->playbackType = $playbackType;
		$result->playSound = $playSound;
		return $result;
	}

	protected function decodePayload(ByteBufferReader $in) : void{
		$this->sharedMetadata = CommonTypes::getString($in);
		$this->playbackContent = CommonTypes::getString($in);
		$this->playbackType = CommonTypes::getString($in);
		$this->playSound = PlaySoundPacket::readPayload($in);
	}

	protected function encodePayload(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->sharedMetadata);
		CommonTypes::putString($out, $this->playbackContent);
		CommonTypes::putString($out, $this->playbackType);
		$this->playSound->writePayload($out);
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return method_exists($handler, "handleClientboundPlayAudioContent")
			? $handler->handleClientboundPlayAudioContent($this)
			: false;
	}
}
