# Bedrock 1.26.70 / protocol 2259 migration

This branch is an in-progress update of the official PMMP BedrockProtocol codebase.
It preserves the upstream package name and PHP namespaces.

## Implemented in this branch

- Protocol metadata and packet IDs for Bedrock 1.26.70.
- Removed the obsolete AddVolumeEntity (0xA6) and RemoveVolumeEntity (0xA7) registrations.
- Added packet implementations and pool registration for:
  - ServerboundRequestOnlineMusicPlaybackPacket (0x16A)
  - PlayerToggleArmorVisibilityRequestPacket (0x16C)
  - ChatPacket (0x169)
  - ClientboundOnlineMusicPlaybackResponsePacket (0x16B)
  - ClientboundMusicPlaybackFailurePacket (0x16D)
  - VirtualContainerOpenPacket (0x16E)
  - VirtualContainerClosePacket (0x16F)
- Added initial metadata and PacketPool regression tests.
- Updated `ResourcePackStackPacket` to serialize the 1-byte `Editor Pack Types` bit field (Core=1, Annotation=2), replacing the legacy boolean; unknown bits are rejected.
- Updated `CommandBlockUpdatePacket` with the required `Last Output Is Raw Message` boolean in both decode and encode paths.
- Added the eight intermediate 1.26.60 packets (IDs 353–360): matchmaking state/cancel, stonecutter recipe selection, passenger-of-block, cursor drag, audio playback and audio registration.
- Added `PassengerOfBlockArguments` and wired it into AddActor, AddPlayer and SetPassengerOfBlock.
- Added 1.26.60/1.26.70 enum and field updates for BuildPlatform, GameMode, Animate hand/swing source, swap-offhand input, GamePadAndMouse input, disc-press crafting and container identifiers.
- Updated command origin serialization from a string to the protocol uint8 enum (0–15).
- Added string attribute values and migrated the DDUI datastore update/change/removal serializers.
- Updated TextPacket queue, PlaySound, Transfer, StartGame managed-chat join information, CommandOutputMessage and StructureBlockUpdate serializers.
- Added a PHP syntax/Composer validation workflow and packet/enum regression assertions.

## Still required before claiming full 1.26.70 support

- Implement remaining changed serializers from both the 1.26.60 and 1.26.70 specifications,
  including all schema-defined helper structures and enums.
- Migrate every packet serializer changed since the 1.26.30 base, including the remaining 1.26.40–1.26.60 and 1.26.70 changes.
- Update shared serializer types, enum values and packet-specific structures.
- Generate create methods and run PHPUnit, PHPStan and binary round-trip tests against
  official protocol schemas and reproducible vanilla packet captures.

Do not treat the protocol metadata update as proof of complete wire compatibility.

- Updated `CommandRequestPacket` to use signed-int32 `CurrentCmdVersion` and command-origin numeric IDs/ActorUniqueID serialization.
- Added protocol enum types for `BuildPlatform`, `CurrentCmdVersion`, `MolangVersion`, creative categories, disconnect reasons, editor packs, SCTP recovery, audio playback and cursor dragging.
- Added matchmaking/stonecutter/audio/passenger packet serializers and protocol metadata regression coverage.

The `bedrock-1.26.70` branch now has an automatic PHP-CS-Fixer pass; the next CI run validates the formatted sources across the supported PHP 8.1–8.4 matrix.

The CI workflow now resolves the official `pocketmine/ext-encoding-polyfill` dev dependency before running PHPStan and PHPUnit, and creates a lock file on branch pushes.


The branch now regenerates and commits packet `create()` methods on pushes. CI has already passed PHPStan and PHPUnit on PHP 8.1, 8.2, 8.3 and 8.4 before the generated-method commit; a fresh full run is required after the generated files are committed.

Generated `create()` methods were committed by CI at `3523930bf8c5b2d0d207493da5d94141492cf8dd`; a new full CI run is triggered against the generated source tree.
