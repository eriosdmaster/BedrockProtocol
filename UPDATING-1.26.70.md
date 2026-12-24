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

## Still required before claiming full 1.26.70 support

- Implement remaining changed serializers,
  including all schema-defined helper structures and enums.
- Migrate every packet serializer changed by the 1.26.70 protocol specification.
- Update shared serializer types, enum values and packet-specific structures.
- Generate create methods and run PHPUnit, PHPStan and binary round-trip tests against
  official protocol schemas and reproducible vanilla packet captures.

Do not treat the protocol metadata update as proof of complete wire compatibility.
