import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:lets_play/common/constants/app_constants.dart';

// Conditional imports for platform-specific implementations
import 'package:image_cropper/image_cropper.dart' if (dart.library.html) 'image_cropper_web_stub.dart' as image_cropper_impl;

// Platform-specific type aliases
typedef PlatformCroppedFile = image_cropper_impl.CroppedFile;
typedef PlatformImageCropper = image_cropper_impl.ImageCropper;
typedef PlatformCropStyle = image_cropper_impl.CropStyle;
typedef PlatformCropAspectRatioPreset = image_cropper_impl.CropAspectRatioPreset;
typedef PlatformAndroidUiSettings = image_cropper_impl.AndroidUiSettings;
typedef PlatformIOSUiSettings = image_cropper_impl.IOSUiSettings;

Future<PlatformCroppedFile?> cropImage(String path, BuildContext context) async {
  if (kIsWeb) {
    // Web implementation - return null since cropping isn't supported on web
    return null;
  } else {
    // Mobile implementation
    PlatformCroppedFile? croppedFile = await PlatformImageCropper().cropImage(
      sourcePath: path,
      cropStyle: PlatformCropStyle.circle,
      aspectRatioPresets: [
        PlatformCropAspectRatioPreset.square,
      ],
      uiSettings: [
        PlatformAndroidUiSettings(
          toolbarTitle: "Avatar",
          toolbarColor: AppColors.purple,
          toolbarWidgetColor: Colors.white,
          showCropGrid: false,
          activeControlsWidgetColor: AppColors.purple,
          backgroundColor: Colors.white,
          hideBottomControls: true,
          lockAspectRatio: true,
        ),
        PlatformIOSUiSettings(
          title: "Avatar",
          aspectRatioLockEnabled: true,
        ),
      ],
    );
    return croppedFile;
  }
}
