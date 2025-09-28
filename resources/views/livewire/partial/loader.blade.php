  <div wire:loading
      wire:target='selectCategoryForFillter,image,selectCategoryForCreata,create,edit,editComment,
      openAllCommentsModal,addComment,confirmingUpdate,selectCategoryForEdit,update,
      search,confirmDelete,delete,show,openEditModal,deleteRole,openAddPermissionModal,
      createPermissionGlobal,deletePermission,togglePermission,updateRolePermissions,
      addPermissionToRole,createRole,openChangePhotoModal,updatePhoto,openAssignRoleModal,
      delete,toggleRole,assignRolesForUser,openChangeNameEmailModal,updateNameAndEmail,
      openChangePasswordModal,updatePassword,logout,selectCategory,confirmingRestore,confirmRestore,
      confirmingRestoreAll,restoreAllPosts,login,register,setCategory'
      class="fixed inset-0 w-full h-full z-5000 flex items-center justify-center bg-white dark:bg-black opacity-70">
      <div class="flex flex-col items-center w-full h-full justify-center align-middle gap-4">
          <!-- Spinner -->
          <div class="w-12 h-12 border-4 border-black dark:border-white border-t-transparent rounded-full animate-spin">
          </div>
          <!-- Text -->
          <div class="text-black dark:text-white text-xl font-semibold">Loading...</div>
      </div>
  </div>
