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

namespace pocketmine\network\mcpe\protocol\types;

final class DisconnectFailReason{
	private function __construct(){}
	public const SUB_CLIENT_LOGIN_NOT_BOUND = 150;
	public const SESSION_RUNTIME_ERROR = 151;
	public const SESSION_INVALID_RESPONSE = 152;
	public const SESSION_NETWORK_ERROR = 153;
	public const SESSION_SERVICE_ERROR = 154;
	public const SESSION_SERVICE_UNAVAILABLE = 155;
	public const SESSION_THROTTLED = 156;
	public const SESSION_REQUEST_REJECTED = 157;
	public const SESSION_UNKNOWN_ERROR = 158;
	public const BROKEN_DATA = 159;
}
